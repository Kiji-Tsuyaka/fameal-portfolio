<?php

namespace App\Http\Controllers;

use App\Services\Tag\TagCreationService;
use App\Support\TagCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * 投稿フォームからのタグ追加Ajaxを受け付けるControllerです。
 * タグの採番・カテゴリ検証のルールはTagCreationServiceへ集約しています。
 */
class TagController extends Controller
{
    public function __construct(private TagCreationService $tags)
    {
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
            'category' => ['required', 'string', 'max:50', Rule::in(TagCategory::all())],
        ]);

        $tag = $this->tags->create($validated['name'], $validated['category']);

        return response()->json($tag);
    }
}
