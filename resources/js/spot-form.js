    let map, marker, geocoder;

    // 地図初期化
    function initializeMap() {
        const defaultLocation = { lat: 35.681236, lng: 139.767125 };
        map = new google.maps.Map(document.getElementById("map"), { center: defaultLocation, zoom: 17 });
        marker = new google.maps.Marker({ map: map, position: defaultLocation });
        geocoder = new google.maps.Geocoder();
        document.getElementById('address').addEventListener('input', debounce(geocodeAddress, 500));
    }

    function geocodeAddress() {
        const address = document.getElementById('address').value;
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

    function debounce(func, delay) {
        let timeout;
        return function() {
            clearTimeout(timeout);
            timeout = setTimeout(func, delay);
        };
    }

    window.onload = initializeMap;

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
            // hidden input を作成・追加
            let hidden = document.getElementById('main_image_path');
            if (!hidden) {
                hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'main_image_path';
                hidden.id = 'main_image_path';
                document.getElementById('spotForm').appendChild(hidden);
            }
            hidden.value = data.path;

            // ファイル名を表示（またはプレビュー）
            // プレビュー表示
            document.getElementById('mainPhotoPreview').innerHTML =
                `<img src="${data.url}" class="w-48 h-48 object-cover mt-2">`;
        }
    });

    document.getElementById('photoInput').addEventListener('change', async function (event) {
        const files = event.target.files;
        if (!files.length) return;

        const category = document.getElementById('photoCategory').value;
        const dynamicInputs = document.getElementById('dynamicInputs');

        // カテゴリごとの表示エリアがなければ作成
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
                // プレビュー表示
                const img = document.createElement('img');
                img.src = data.url;
                img.className = "w-32 h-32 object-cover mr-2 mb-2 inline-block";
                categoryWrapper.appendChild(img);

                // hidden input 追加（Laravelに送信）
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = `category_images_path[${category}][]`;
                input.value = data.path;
                categoryWrapper.appendChild(input);
            }
        }

        // リセットして再選択できるように
        event.target.value = '';
    });

    // カスタムタグ追加
    function addCustomTag(groupName, button) {
        const newTag = prompt(`${groupName}に追加する項目を入力してください`);
        if (newTag) {
            const wrapper = button.closest('.mb-3').querySelector('.flex.flex-wrap');
            const label = document.createElement('label');
            label.className = "inline-flex items-center";

            const input = document.createElement('input');
            input.type = "checkbox";
            input.name = "tags[]";
            input.value = newTag;
            input.checked = true;
            input.className = "h-4 w-4 text-[#BFC9BD] border-gray-300 rounded";

            const span = document.createElement('span');
            span.className = "ml-2 text-sm text-[#4A3C31]";
            span.textContent = newTag;

            label.appendChild(input);
            label.appendChild(span);
            wrapper.appendChild(label);
        }
    }

    // メニュー項目追加
    function addMenuItem() {
        const genreSelect = document.getElementById("genreSelect");
        const genreName = genreSelect.options[genreSelect.selectedIndex]?.text ?? '未選択';
        const item = prompt(`${genreName}のメニューを追加してください`);
        if (item) {
            const menuItems = document.getElementById("menuItems");
            const span = document.createElement("span");
            span.textContent = item;
            span.className = 'bg-[#EFE5CB] text-[#4A3C31] px-3 py-1 rounded-full text-sm';
            menuItems.appendChild(span);

            const input = document.createElement("input");
            input.type = "hidden";
            input.name = "menu_items[]";
            input.value = item;
            menuItems.appendChild(input);
        }
    }

    // カスタムジャンル追加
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

        // 以前のメニュー表示をリセット
        menuItemsDiv.innerHTML = "";

        if (!genreId || genreId === "0") return;

        try {
            const res = await fetch(`/api/genres/${genreId}/menu-items`);
            const items = await res.json();

            items.forEach(item => {
                const tag = document.createElement("span");
                tag.textContent = item.name;
                tag.className = 'menu-tag unselected bg-[#EFE5CB] text-[#4A3C31] px-3 py-1 rounded-full text-sm cursor-pointer transition';
                tag.dataset.name = item.name;

                tag.addEventListener("click", function () {
                    tag.classList.toggle('selected');
                    tag.classList.toggle('unselected');

                    if (tag.classList.contains('selected')) {
                        tag.classList.remove('bg-[#EFE5CB]', 'text-[#4A3C31]');
                        tag.classList.add('bg-[#4A3C31]', 'text-white');
                    } else {
                        tag.classList.remove('bg-[#4A3C31]', 'text-white');
                        tag.classList.add('bg-[#EFE5CB]', 'text-[#4A3C31]');
                    }

                    updateMenuItemInputs();
                });

                menuItemsDiv.appendChild(tag);
            });

            updateMenuItemInputs(); // 初期化
        } catch (error) {
            console.error("メニュー取得失敗:", error);
        }

        function updateMenuItemInputs() {
            // 既存の hidden input を削除
            document.querySelectorAll("input[name='menu_items[]']").forEach(el => el.remove());

            // 選択されているタグだけ hidden input を追加
            document.querySelectorAll(".menu-tag.selected").forEach(tag => {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = "menu_items[]";
                input.value = tag.dataset.name;
                menuItemsDiv.appendChild(input);
            });
        }
    });

    window.addEventListener("load", function () {
        const genreSelect = document.getElementById("genreSelect");
        if (genreSelect.value && genreSelect.value !== "0") {
            // 強制的に change イベントを発火させる
            const event = new Event("change");
            genreSelect.dispatchEvent(event);
        }
    });