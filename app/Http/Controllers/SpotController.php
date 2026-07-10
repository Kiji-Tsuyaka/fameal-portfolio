<?php

namespace App\Http\Controllers;

use App\Http\Requests\Spot\ConfirmSpotRequest;
use App\Http\Requests\Spot\StoreSpotRequest;
use App\Http\Requests\Spot\UpdateSpotRequest;
use App\Http\Requests\Spot\UploadCategoryImageRequest;
use App\Http\Requests\Spot\UploadTempImageRequest;
use App\Models\Spot;
use App\Models\Tag;
use App\Services\Spot\SpotFormDataService;
use App\Services\Spot\SpotImageService;
use App\Services\Spot\SpotQueryService;
use App\Services\Spot\SpotRegistrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * スポット画面全体の入口になるControllerです。
 * 画面遷移とレスポンス生成だけを担当し、検索・フォームデータ・画像・登録処理はServiceへ委譲しています。
 */
class SpotController extends Controller
{
    public function __construct(
        private SpotQueryService $spotQuery,
        private SpotFormDataService $formData,
        private SpotImageService $spotImages,
        private SpotRegistrationService $registration,
    ) {
    }

    // トップページ用に最新スポットを少数だけ取得します。
    public function index()
    {
        $spots = $this->spotQuery->top();
        $tags = Tag::all();

        return view('spot.index', [
            'spots' => $spots,
            'categories' => $tags,
        ]);
    }

    // 全スポット一覧はページネーション付きで取得します。
    public function list()
    {
        $spots = $this->spotQuery->latest();
        $categories = Tag::all();

        return view('spot.list', compact('spots', 'categories'));
    }

    public function category(string $slug)
    {
        $spots = $this->spotQuery->byCategorySlug($slug);
        $categories = Tag::all();

        return view('spot.list', [
            'spots' => $spots,
            'categories' => $categories,
            'filterTitle' => '「' . rawurldecode($slug) . '」',
        ]);
    }

    // 投稿フォームに必要なジャンル・タグ・初期値をServiceからまとめて受け取ります。
    public function create()
    {
        return view('spot.create', [
            'genres' => $this->formData->genres(),
            'mode' => 'create',
            'tagsByCategory' => $this->formData->tagsByCategory(),
            'tagGroups' => $this->formData->tagGroups(),
            'customizableTagCategories' => $this->formData->customizableTagCategories(),
            'input' => $this->formData->emptyInput(),
        ]);
    }

    public function uploadTemp(UploadTempImageRequest $request)
    {
        $path = $this->spotImages->storeMainTemporarily($request->file('image'));

        return response()->json([
            'url' => asset('storage/' . $path),
            'path' => $path,
        ]);
    }

    // 確認画面では、入力値の検証・一時画像保存・表示用データ整形までを行います。
    public function confirm(ConfirmSpotRequest $request)
    {
        $mode = $request->input('mode', 'create');
        $input = $request->validated();

        if ($request->hasFile('main_image')) {
            $input['main_image_path'] = $this->spotImages->storeMainTemporarily($request->file('main_image'));
        }

        unset($input['main_image']);
        $input['genre_id'] = $this->formData->normalizeGenreId((string) $input['genre_id']);

        return view('spot.confirm', [
            'input' => $input + ['id' => $request->input('id')],
            'mode' => $mode,
            'genres' => $this->formData->genreNameMap(),
            'groupedTags' => $this->formData->groupedTags($input['tags'] ?? [], $input['tag_categories'] ?? []),
        ]);
    }

    // 確定ボタン押下後はServiceへ保存処理を任せ、Controllerは完了画面へリダイレクトします。
    public function store(StoreSpotRequest $request)
    {
        $userId = Auth::id() ?? Auth::guard('admin')->id();
        abort_unless($userId, 403);

        $spot = $this->registration->create($request->validated(), $userId);

        return redirect()->route('spot.complete', ['id' => $spot->id]);
    }

    // カテゴリ画像は確認画面へ進む前に一時保存し、登録確定時に本保存へ移動します。
    public function uploadCategoryImage(UploadCategoryImageRequest $request)
    {
        $path = $this->spotImages->storeCategoryTemporarily(
            $request->file('image'),
            $request->validated('category'),
        );

        return response()->json([
            'url' => asset("storage/{$path}"),
            'path' => $path,
            'filename' => basename($path),
        ]);
    }

    // 確認画面から戻ったときに、hiddenで保持した入力値をフォームへ戻します。
    public function back(Request $request)
    {
        $input = json_decode($request->input('back_data'), true) ?? [];
        $mode = $request->input('mode', 'create');

        if ($mode === 'edit' && isset($input['id'])) {
            return redirect()->route('spot.edit', ['id' => $input['id']])
                ->withInput($input)
                ->with('mode', 'edit');
        }

        return redirect()->route('spot.create')
            ->withInput($input)
            ->with('mode', 'create');
    }

    public function complete($id)
    {
        $spot = Spot::findOrFail($id);

        return view('spot.complete', compact('spot'));
    }

    // 詳細画面ではレビュー・画像・いいね状態をまとめて読み込み、N+1を避けます。
    public function show($id)
    {
        $spot = Spot::with([
            'tags',
            'genre',
            'favorites',
            'reviews.user',
            'reviews.likedByUsers',
            'reviews.images',
        ])->findOrFail($id);

        $user = Auth::user();

        return view('spot.show', compact('spot', 'user'));
    }

    public function update(UpdateSpotRequest $request, $id)
    {
        $spot = Spot::findOrFail($id);
        $this->registration->update($spot, $request->validated());

        return redirect()->route('spot.show', $spot->id)->with('success', 'スポット情報を更新しました');
    }

    // 編集フォームも新規投稿と同じBladeを使うため、Spotを入力配列へ変換して渡します。
    public function edit($id)
    {
        $spot = Spot::with(['tags'])->findOrFail($id);
        abort_unless(Auth::check() || Auth::guard('admin')->check(), 403);

        return view('spot.edit', [
            'spot' => $spot,
            'genres' => $this->formData->genres(),
            'input' => $this->formData->inputFromSpot($spot),
            'tagsByCategory' => $this->formData->tagsByCategory(),
            'tagGroups' => $this->formData->tagGroups(),
            'customizableTagCategories' => $this->formData->customizableTagCategories(),
            'mode' => 'edit',
        ]);
    }

    public function favoriteRanking()
    {
        $spots = $this->spotQuery->favoriteRanking();

        return view('spot.favorite-ranking', compact('spots'));
    }

    // 複数ワード検索の具体的な条件組み立てはSpotQueryServiceに閉じ込めています。
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');
        $spots = $this->spotQuery->search($keyword);
        $categories = Tag::all();

        return view('spot.search', compact('spots', 'keyword', 'categories'));
    }

    public function listByTime($time)
    {
        return view('spot.list', [
            'spots' => $this->spotQuery->byTime($time),
            'categories' => Tag::all(),
            'filterTitle' => "「{$time} 」",
        ]);
    }

    public function listByGenre($genre)
    {
        return view('spot.list', [
            'spots' => $this->spotQuery->byGenre($genre),
            'categories' => Tag::all(),
            'filterTitle' => "「{$genre}」 ",
        ]);
    }

    public function listByMenu($genre, $menu)
    {
        return view('spot.list', [
            'spots' => $this->spotQuery->byMenu($genre, $menu),
            'categories' => Tag::all(),
            'filterTitle' => "「{$genre} - {$menu} 」",
        ]);
    }

    public function listByAge($ageGroup)
    {
        return view('spot.list', [
            'spots' => $this->spotQuery->byAge($ageGroup),
            'categories' => Tag::all(),
            'filterTitle' => "「 {$ageGroup}」",
        ]);
    }

    public function listByService($category)
    {
        return view('spot.list', [
            'spots' => $this->spotQuery->byService($category),
            'categories' => Tag::all(),
            'filterTitle' => "「{$category}」",
        ]);
    }

    public function listByArea($area)
    {
        return view('spot.list', [
            'spots' => $this->spotQuery->byArea($area),
            'categories' => Tag::all(),
            'filterTitle' => "「{$area}」",
        ]);
    }
}
