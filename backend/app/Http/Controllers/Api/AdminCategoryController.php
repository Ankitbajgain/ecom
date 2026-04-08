<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreAdminCategoryRequest;
use App\Http\Requests\Api\UpdateAdminCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminCategoryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        abort_unless($request->user()?->isStaff(), 403);

        $categories = Category::query()
            ->with(['parent'])
            ->withCount('products')
            ->orderBy('name')
            ->get();

        return CategoryResource::collection($categories);
    }

    public function store(StoreAdminCategoryRequest $request): CategoryResource
    {
        abort_unless($request->user()?->isStaff(), 403);

        $category = Category::create($this->payload($request, $request->validated()));

        return new CategoryResource($category->load(['parent', 'children'])->loadCount('products'));
    }

    public function update(UpdateAdminCategoryRequest $request, Category $category): CategoryResource
    {
        abort_unless($request->user()?->isStaff(), 403);

        $this->guardAgainstDescendantParent($category, $request->integer('parent_id'));

        $category->update($this->payload($request, $request->validated(), $category));

        return new CategoryResource($category->fresh()->load(['parent', 'children'])->loadCount('products'));
    }

    public function destroy(Request $request, Category $category): JsonResponse
    {
        abort_unless($request->user()?->isStaff(), 403);

        if ($category->children()->exists()) {
            throw ValidationException::withMessages([
                'category' => ['Delete or reassign child categories before removing this category.'],
            ]);
        }

        if ($category->products()->exists()) {
            throw ValidationException::withMessages([
                'category' => ['Delete or reassign products before removing this category.'],
            ]);
        }

        if ($category->banner_path) {
            Storage::disk('public')->delete($category->banner_path);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted successfully.']);
    }

    private function payload(Request $request, array $validated, ?Category $category = null): array
    {
        unset($validated['banner']);
        $slugSource = $validated['slug'] ?: $validated['name'];
        $validated['slug'] = $this->uniqueSlug($slugSource, $category?->id);
        $validated['is_active'] = (bool) ($validated['is_active'] ?? true);

        if ($request->hasFile('banner')) {
            if ($category?->banner_path) {
                Storage::disk('public')->delete($category->banner_path);
            }

            $validated['banner_path'] = $request->file('banner')->store('categories', 'public');
        }

        return $validated;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($source) ?: Str::random(8);
        $slug = $baseSlug;
        $suffix = 2;

        while (Category::query()
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function guardAgainstDescendantParent(Category $category, ?int $parentId): void
    {
        if (! $parentId) {
            return;
        }

        $currentParentId = $parentId;

        while ($currentParentId) {
            if ($currentParentId === $category->id) {
                throw ValidationException::withMessages([
                    'parent_id' => ['A category cannot be moved beneath itself or one of its descendants.'],
                ]);
            }

            $currentParentId = Category::query()->whereKey($currentParentId)->value('parent_id');
        }
    }
}