@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">

    <h2 class="text-3xl font-bold text-[#4A3C31] mb-8 text-center font-m-plus-rounded">
        {{ $mode === 'edit' ? 'Edit' : 'New' }}
    </h2>

    <form id="spotForm" method="POST" action="{{ route('spot.confirm') }}" enctype="multipart/form-data" class="space-y-8">
      @csrf
      <input type="hidden" name="mode" value="{{ $mode }}">
      @if ($mode === 'edit')
          <input type="hidden" name="id" value="{{ $spot->id }}">
      @endif

        {{-- 店舗情報 --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-2xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Shop information</h3>

            <div class="mb-4">
                <label class="block font-bold text-[#4A3C31] mb-1">店舗名</label>
                @error('name')<div class="text-red-600 text-sm mb-1">{{ $message }}</div>@enderror
                <x-input name="name" type="text" value="{{ old('name', $input['name'] ?? '') }}" />
            </div>

            <div class="mb-4">
                <label class="block font-bold text-[#4A3C31] mb-1">住所</label>
                @error('address')<div class="text-red-600 text-sm mb-1">{{ $message }}</div>@enderror
                <x-input name="address" id="address" type="text" value="{{ old('address', $input['address'] ?? '') }}" />
            </div>

            <div class="mb-4"><x-input label="電話番号" name="tel" type="text" value="{{ old('tel', $input['tel'] ?? '') }}" /></div>
            <div class="mb-4"><x-input label="アクセス" name="access" type="text" value="{{ old('access', $input['access'] ?? '') }}" /></div>
            <div class="mb-4"><x-input label="営業時間" name="open_hours" type="text" value="{{ old('open_hours', $input['open_hours'] ?? '') }}" /></div>
            <div class="mb-4"><x-input label="定休日" name="holidays" type="text" value="{{ old('holidays', $input['holidays'] ?? '') }}" /></div>
            <div class="mb-4"><x-input label="駐車場" name="parking" type="text" value="{{ old('parking', $input['parking'] ?? '') }}" /></div>
            <div class="mb-4"><x-input label="ウェブサイト" name="website" type="url" value="{{ old('website', $input['website'] ?? '') }}" /></div>
            <div class="mb-4"><x-input label="Instagram" name="instagram" type="url" value="{{ old('instagram', $input['instagram'] ?? '') }}" /></div>

            {{-- 営業時間帯（お店情報） --}}
            <div class="mb-4">
                <label class="block mb-1 font-bold text-[#4A3C31]">営業時間帯</label>
                @php
                    $timeOptions = ['モーニング', 'ランチ', 'ディナー'];
                    $selectedTimes = old('available_times', $input['available_times'] ?? []);
                      if (!is_array($selectedTimes)) {
                          $selectedTimes = json_decode($selectedTimes, true) ?? [];
                      }
                @endphp
                <div class="flex flex-wrap gap-4">
                    @foreach ($timeOptions as $time)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="available_times[]" value="{{ $time }}" {{ in_array($time, $selectedTimes) ? 'checked' : '' }} class="h-4 w-4 text-[#BFC9BD] border-gray-300 rounded">
                            <span class="ml-2 text-sm text-[#4A3C31]">{{ $time }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- ジャンル --}}
            <div class="mb-4">
                <label class="block mb-1 font-bold text-[#4A3C31]">ジャンル</label>
                @error('genre_id')
                    <div class="text-red-600 text-sm mb-1">{{ $message }}</div>
                @enderror
                <select id="genreSelect" name="genre_id" class="border rounded-lg p-3 w-full mb-4">
                    <option value="">選択してください</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}"
                            {{ old('genre_id', $input['genre_id'] ?? '') == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>

                                @php
                    $selectedMenuItems = old('menu_items', $input['menu_items'] ?? []);
                    if (!is_array($selectedMenuItems)) {
                        $selectedMenuItems = json_decode($selectedMenuItems, true) ?? [];
                    }
                @endphp
                <div id="menuItems" class="flex flex-wrap gap-2 mb-2">
                    @foreach ($selectedMenuItems as $menuItem)
                        <span class="menu-tag selected bg-[#4A3C31] text-white px-3 py-1 rounded-full text-sm cursor-pointer transition" data-name="{{ $menuItem }}">{{ $menuItem }}</span>
                        <input type="hidden" name="menu_items[]" value="{{ $menuItem }}">
                    @endforeach
                </div>

                <div class="flex gap-4">
                    <button type="button" onclick="addGenre()" class="text-sm text-[#4A3C31] hover:text-[#6B573D] flex items-center">
                        <i class="fas fa-plus mr-1"></i> ジャンルを追加
                    </button>
                    <button type="button" onclick="addMenuItem()" class="text-sm text-[#4A3C31] hover:text-[#6B573D] flex items-center">
                        <i class="fas fa-plus mr-1"></i> メニューを追加
                    </button>
                </div>
            </div>

            {{-- 支払い方法 --}}
            <div class="mb-4">
                <label class="block mb-1 font-bold text-[#4A3C31]">支払い方法</label>
                <div class="flex flex-wrap gap-4">
                    @php
                        $paymentOptions = ['現金', 'クレジットカード', '電子マネー', 'QRコード決済'];
                        $selectedPayments = old('payment_methods', $input['payment_methods'] ?? []);
                        if (!is_array($selectedPayments)) {
                            $selectedPayments = json_decode($selectedPayments, true) ?? [];
                        }
                    @endphp
                    @foreach ($paymentOptions as $method)
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="payment_methods[]" value="{{ $method }}" {{ in_array($method, $selectedPayments) ? 'checked' : '' }} class="h-4 w-4 text-[#BFC9BD] border-gray-300 rounded"/>
                            <span class="ml-2 text-sm text-[#4A3C31]">{{ $method }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- 画像アップロード --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Photo</h3>

            {{-- メイン画像選択エリア --}}
            <div class="mb-8">
                <label class="block mb-1 font-bold text-[#4A3C31]">
                    メイン画像 @if ($mode !== 'edit')（必須）@endif
                </label>
                @error('main_image_path')
                    <div class="text-red-600 text-sm mb-1">{{ $message }}</div>
                @enderror

                {{-- ボタン --}}
                <div>
                    <input type="file" id="mainPhotoInput" name="main_image" accept="image/*" class="hidden">
                    <button type="button" onclick="document.getElementById('mainPhotoInput').click()"
                        class="bg-[#BFC9BD] text-[#4A3C31] px-4 py-2 rounded-full text-base">
                        メイン画像を選択
                    </button>
                </div>

                {{-- プレビュー表示（ボタンの下に表示） --}}
                                @php
                    $existingMainImagePath = old('main_image_path', $input['main_image_path'] ?? '');
                @endphp
                <div id="mainPhotoPreview" class="mt-4">
                    @if ($existingMainImagePath)
                        <img src="{{ asset('storage/' . $existingMainImagePath) }}" class="w-48 h-48 object-cover mt-2 rounded-lg">
                    @endif
                </div>
                @if ($existingMainImagePath)
                    <input type="hidden" name="main_image_path" id="main_image_path" value="{{ $existingMainImagePath }}">
                @endif
            </div>

            {{-- カテゴリ画像 --}}
            <div class="mb-4">
                <label class="block mb-1 font-bold text-[#4A3C31]">画像カテゴリ</label>
                <select id="photoCategory" class="border rounded-lg p-3 w-full">
                    <option value="外観">外観</option>
                    <option value="内観">内観</option>
                    <option value="メニュー">メニュー</option>
                    <option value="料理">料理</option>
                    <option value="サービス">サービス</option>
                </select>
            </div>

            <div class="mb-4">
                <input type="file" id="photoInput" accept="image/*" class="hidden" multiple>
                <div class="flex items-center gap-4">
                    <button type="button" onclick="document.getElementById('photoInput').click()"
                        class="bg-[#BFC9BD] text-[#4A3C31] px-4 py-2 rounded-full text-base">
                        ファイルを選択
                    </button>
                    <div id="photoFilesDisplay" class="text-sm text-[#4A3C31]">カテゴリごとにファイルを選択してください</div>
                </div>
            </div>

            {{-- hidden input やプレビュー画像が追加される場所 --}}
            @php
                $existingCategoryImages = old('category_images_path', $input['category_images_path'] ?? []);
                if (!is_array($existingCategoryImages)) {
                    $existingCategoryImages = [];
                }
            @endphp
            <div id="dynamicInputs" class="mt-4">
                @foreach ($existingCategoryImages as $category => $paths)
                    <div id="category-{{ $category }}" class="mb-4">
                        <div class="font-bold mb-2">{{ $category }}</div>
                        @foreach ((array) $paths as $path)
                            <img src="{{ asset('storage/' . $path) }}" class="w-32 h-32 object-cover mr-2 mb-2 inline-block rounded">
                            <input type="hidden" name="category_images_path[{{ $category }}][]" value="{{ $path }}">
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        {{-- タグ（設備情報） --}}
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Facility information</h3>
            <div class="mb-4">
                @php
                    $facilityGroups = $tagGroups ?? [];
                    $selectedTags = old('tags', $input['tags'] ?? []);
                    if (!is_array($selectedTags)) {
                        $selectedTags = json_decode($selectedTags, true) ?? [];
                    }
                    $customizableTagCategories = $customizableTagCategories ?? [];
                @endphp

                @foreach ($facilityGroups as $group => $tags)
                    <div class="mb-3">
                        <div class="bg-[#F7EBD6] p-2 rounded">
                            <h4 class="font-bold">{{ $group }}</h4>
                        </div>

                        <div class="flex flex-wrap gap-4 p-3">
                            @foreach ($tags as $tag)
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="tags[]" value="{{ $tag }}" {{ in_array($tag, $selectedTags) ? 'checked' : '' }} class="h-4 w-4 text-[#BFC9BD] border-gray-300 rounded">
                                    <input type="hidden" name="tag_categories[{{ $tag }}]" value="{{ $group }}">
                                    <span class="ml-2 text-sm text-[#4A3C31]">{{ $tag }}</span>
                                </label>
                            @endforeach
                        </div>

                        @if (in_array($group, $customizableTagCategories, true))
                        <div class="pl-3">
                            <button type="button" onclick="addCustomTag(@js($group), this)" class="...">
                                <i class="fas fa-plus mr-1"></i> 項目を追加
                            </button>
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>


        {{-- 地図 --}}
        @php
            $mapAddress = old('address', $input['address'] ?? '');
            $mapLatitude = old('latitude', $input['latitude'] ?? '');
            $mapLongitude = old('longitude', $input['longitude'] ?? '');
            $hasMapCoordinates = filled($mapLatitude) && filled($mapLongitude);
            $initialMapQuery = $hasMapCoordinates ? "{$mapLatitude},{$mapLongitude}" : ($mapAddress ?: '東京駅');
            $googleMapsKey = config('services.google_maps.key');
        @endphp
        <div class="bg-white rounded-xl shadow-md p-6 mb-8">
            <h3 class="text-xl font-bold mb-4 text-[#4A3C31] font-m-plus-rounded">Map</h3>
            @if ($googleMapsKey)
                <div id="map" class="w-full h-64 rounded-lg bg-[#F7EBD6]"></div>
            @else
                <iframe
                    id="mapPreviewFrame"
                    src="https://www.google.com/maps?q={{ rawurlencode($initialMapQuery) }}&z=17&output=embed"
                    class="w-full h-64 rounded-lg border-0 bg-[#F7EBD6]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                    title="地図プレビュー">
                </iframe>
                <p class="mt-2 text-sm text-[#756758]">住所を入力すると地図プレビューが更新されます。</p>
            @endif
            <input type="hidden" name="latitude" id="latitude" value="{{ $mapLatitude }}">
            <input type="hidden" name="longitude" id="longitude" value="{{ $mapLongitude }}">
        </div>

        {{-- 送信ボタン --}}
        <div class="text-center">
            <x-button type="submit" class="bg-[#4A3C31] text-white px-10 py-3 rounded-full text-base hover:bg-[#6B573D] transition">
                Preview
            </x-button>
        </div>
    </form>
</div>

{{-- Google Map & 画像プレビューJS --}}
@if (config('services.google_maps.key'))
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps.key') }}&libraries=places"></script>
@endif
<script>
    let map, marker, geocoder;
    const hasGoogleMapsKey = @json((bool) config('services.google_maps.key'));

    function initializeMap() {
        if (!hasGoogleMapsKey || !window.google || !google.maps) {
            initializeEmbedMapPreview();
            return;
        }

        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        const defaultLocation = Number.isFinite(lat) && Number.isFinite(lng)
            ? { lat, lng }
            : { lat: 35.681236, lng: 139.767125 };
        map = new google.maps.Map(document.getElementById("map"), { center: defaultLocation, zoom: 17 });
        marker = new google.maps.Marker({ map: map, position: defaultLocation });
        geocoder = new google.maps.Geocoder();
        const addressInput = document.getElementById('address');
        addressInput.addEventListener('input', debounce(geocodeAddress, 500));

        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            geocodeAddress();
        }
    }

    function geocodeAddress() {
        if (!geocoder) return;

        const address = document.getElementById('address').value;
        if (!address.trim()) return;

        geocoder.geocode({ address: address }, (results, status) => {
            if (status === 'OK') {
                const location = results[0].geometry.location;
                map.setCenter(location);
                marker.setPosition(location);
                document.getElementById('latitude').value = location.lat();
                document.getElementById('longitude').value = location.lng();
            }
        });
    }

    function updateEmbedMapPreview() {
        const iframe = document.getElementById('mapPreviewFrame');
        if (!iframe) return;

        const address = document.getElementById('address').value.trim();
        const query = address || '東京駅';
        iframe.src = `https://www.google.com/maps?q=${encodeURIComponent(query)}&z=17&output=embed`;
    }

    function initializeEmbedMapPreview() {
        const addressInput = document.getElementById('address');
        if (!addressInput) return;

        addressInput.addEventListener('input', debounce(updateEmbedMapPreview, 500));
    }

    function debounce(func, delay) {
        let timeout;
        return function() {
            clearTimeout(timeout);
            timeout = setTimeout(func, delay);
        };
    }

    window.addEventListener('load', function () {
        if (hasGoogleMapsKey && window.google && google.maps) {
            initializeMap();
        } else {
            initializeEmbedMapPreview();
        }
    });

    document.getElementById('mainPhotoInput').addEventListener('change', async (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('image', file);

        const res = await fetch("{{ route('spot.upload_temp') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: formData
        });

        const data = await res.json();
        if (data.url) {
            let hidden = document.getElementById('main_image_path');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'main_image_path';
                hidden.id = 'main_image_path';
                document.getElementById('spotForm').appendChild(hidden);
            }
            hidden.value = data.path;

            document.getElementById('mainPhotoPreview').innerHTML =
                `<img src="${data.url}" class="w-48 h-48 object-cover mt-2">`;
        }
    });

    document.getElementById('photoInput').addEventListener('change', async function (event) {
        const files = event.target.files;
        if (!files.length) return;

        const category = document.getElementById('photoCategory').value;
        const dynamicInputs = document.getElementById('dynamicInputs');

        let categoryWrapper = document.getElementById(`category-${category}`);
        if (!categoryWrapper) {
            categoryWrapper = document.createElement('div');
            categoryWrapper.id = `category-${category}`;
            categoryWrapper.classList.add('mb-4');
            categoryWrapper.innerHTML = `<div class="font-bold mb-2">${category}</div>`;
            dynamicInputs.appendChild(categoryWrapper);
        }

        for (const file of files) {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('category', category);

            const res = await fetch("{{ route('spot.upload_temp') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: formData
            });

            const data = await res.json();

            if (data.url && data.path) {
                const img = document.createElement('img');
                img.src = data.url;
                img.className = "w-32 h-32 object-cover mr-2 mb-2 inline-block";
                categoryWrapper.appendChild(img);

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `category_images_path[${category}][]`;
                input.value = data.path;
                categoryWrapper.appendChild(input);
            }
        }

        event.target.value = '';
    });
</script>

    <script>
    async function addCustomTag(groupName, button) {
        const newTag = prompt(`${groupName}に追加する項目を入力してください`);
        if (!newTag) return;

        try {
            const res = await fetch('/tags', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    name: newTag,
                    category: groupName
                })
            });

            if (!res.ok) throw new Error('登録に失敗しました');
            const data = await res.json();

            const wrapper = button.closest('.mb-3').querySelector('.flex.flex-wrap');
            const label = document.createElement('label');
            label.className = "inline-flex items-center";

            const input = document.createElement('input');
            input.type = "checkbox";
            input.name = "tags[]";
            input.value = data.name;
            input.checked = true;
            input.className = "h-4 w-4 text-[#BFC9BD] border-gray-300 rounded";

            const span = document.createElement('span');
            span.className = "ml-2 text-sm text-[#4A3C31]";
            span.textContent = data.name;

            const categoryInput = document.createElement('input');
            categoryInput.type = 'hidden';
            categoryInput.name = `tag_categories[${data.name}]`;
            categoryInput.value = data.category || groupName;

            label.appendChild(input);
            label.appendChild(span);
            wrapper.appendChild(label);
            wrapper.appendChild(categoryInput);
        } catch (error) {
            console.error(error);
            alert('タグの追加に失敗しました');
        }
    }

    function applyMenuTagStyle(tag) {
        if (tag.classList.contains('selected')) {
            tag.classList.remove('bg-[#EFE5CB]', 'text-[#4A3C31]');
            tag.classList.add('bg-[#4A3C31]', 'text-white');
        } else {
            tag.classList.remove('bg-[#4A3C31]', 'text-white');
            tag.classList.add('bg-[#EFE5CB]', 'text-[#4A3C31]');
        }
    }

    function updateMenuItemInputs() {
        const menuItemsDiv = document.getElementById("menuItems");

        document.querySelectorAll("input[name='menu_items[]']").forEach(el => el.remove());

        document.querySelectorAll(".menu-tag.selected").forEach(tag => {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "menu_items[]";
            input.value = tag.dataset.name;
            menuItemsDiv.appendChild(input);
        });
    }

    function createMenuTag(name, selected = false) {
        const tag = document.createElement("span");
        tag.textContent = name;
        tag.className = `menu-tag ${selected ? 'selected' : 'unselected'} px-3 py-1 rounded-full text-sm cursor-pointer transition`;
        tag.dataset.name = name;
        applyMenuTagStyle(tag);

        tag.addEventListener("click", function () {
            tag.classList.toggle('selected');
            tag.classList.toggle('unselected');
            applyMenuTagStyle(tag);
            updateMenuItemInputs();
        });

        return tag;
    }

    function addMenuItem() {
        const genreSelect = document.getElementById("genreSelect");
        const genreName = genreSelect.options[genreSelect.selectedIndex]?.text ?? '未選択';
        const item = prompt(`${genreName}のメニューを追加してください`);
        if (!item) return;

        const menuItems = document.getElementById("menuItems");
        menuItems.appendChild(createMenuTag(item, true));
        updateMenuItemInputs();
    }

    function addGenre() {
        const newGenre = prompt("新しいジャンルを入力してください");
        if (newGenre) {
            const genreSelect = document.getElementById("genreSelect");
            const option = document.createElement("option");
            option.value = `custom_${newGenre}`;
            option.textContent = newGenre;
            genreSelect.appendChild(option);
            genreSelect.value = option.value;
        }
    }

    document.getElementById("genreSelect").addEventListener("change", async function () {
        const genreId = this.value;
        const menuItemsDiv = document.getElementById("menuItems");
        const selectedItems = Array.from(document.querySelectorAll("input[name='menu_items[]']")).map(input => input.value);

        menuItemsDiv.innerHTML = "";

        if (!genreId || genreId === "0") return;

        try {
            const res = await fetch(`/api/genres/${genreId}/menu-items`);
            const items = await res.json();

            items.forEach(item => {
                menuItemsDiv.appendChild(createMenuTag(item.name, selectedItems.includes(item.name)));
            });

            selectedItems
                .filter(name => !items.some(item => item.name === name))
                .forEach(name => menuItemsDiv.appendChild(createMenuTag(name, true)));

            updateMenuItemInputs();
        } catch (error) {
            console.error("メニュー取得失敗:", error);
        }
    });

    window.addEventListener("load", function () {
        const genreSelect = document.getElementById("genreSelect");
        if (genreSelect.value && genreSelect.value !== "0") {
            const event = new Event("change");
            genreSelect.dispatchEvent(event);
        }
    });
    </script>
@endsection
