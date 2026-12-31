@push('styles')
    <style>
        .iu-drop {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 28px 16px;
            text-align: center;
            cursor: pointer;
            color: #64748b;
            background: #f8fafc;
            transition: all .15s ease-in-out;
        }
        .iu-drop:hover,
        .iu-drop.iu-dragover {
            border-color: #0d9488;
            color: #0d9488;
            background: #f0fdfa;
        }
        .iu-drop.iu-disabled {
            opacity: .5;
            pointer-events: none;
        }
        .iu-thumb {
            position: relative;
            width: 96px;
            height: 96px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            background: #fff;
        }
        .iu-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .iu-thumb.iu-uploading img { opacity: .35; }
        .iu-thumb.iu-uploading::after {
            content: "\f1ce";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: iu-spin 1s linear infinite;
            color: #0d9488;
        }
        @keyframes iu-spin { to { transform: rotate(360deg); } }
        .iu-main-badge {
            position: absolute;
            top: 4px;
            right: 4px;
            background: #0d9488;
            color: #fff;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 999px;
            z-index: 2;
        }
        .iu-actions {
            position: absolute;
            bottom: 4px;
            left: 4px;
            display: flex;
            gap: 4px;
            z-index: 2;
        }
        .iu-actions button {
            width: 22px;
            height: 22px;
            border: none;
            border-radius: 6px;
            background: rgba(15, 23, 42, .75);
            color: #fff;
            font-size: 11px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .iu-actions button:hover { background: #dc2626; }
    </style>
@endpush

<div class="image-uploader"
     data-folder="{{ $folder }}"
     data-upload-url="{{ route('manage.upload-image') }}"
     data-delete-url="{{ route('manage.upload-image.destroy') }}"
     data-csrf="{{ csrf_token() }}">
    <div class="iu-drop">
        <i class="fa-solid fa-cloud-arrow-up fa-2x mb-2 d-block"></i>
        برای افزودن تصویر کلیک کنید یا فایل‌ها را همین‌جا رها کنید
        <div class="form-text mt-1 mb-0">اولین تصویر به‌عنوان تصویر اصلی ذخیره می‌شود. (jpg, png, webp, gif - حداکثر ۴ مگابایت)</div>
    </div>
    <input type="file" multiple accept="image/*" hidden>
    <div class="iu-list d-flex flex-wrap gap-2 mt-3"></div>
    @error('images')
        <div class="text-danger small mt-2">{{ $message }}</div>
    @enderror
    @foreach(($existingImages ?? []) as $name)
        <input type="hidden" class="iu-existing" data-name="{{ $name }}" value="{{ asset('images/' . $folder . '/' . $name) }}">
    @endforeach
</div>

@once
@push('scripts')
    <script>
        $(function () {
            $('.image-uploader').each(function () {
                var $box = $(this);
                var $drop = $box.find('.iu-drop');
                var $file = $box.find('input[type=file]');
                var $list = $box.find('.iu-list');
                var pending = 0;

                function renderBadge() {
                    $list.find('.iu-main-badge').remove();
                    $list.find('.iu-thumb').first().prepend('<span class="iu-main-badge">اصلی</span>');
                    $box.trigger('iu:change');
                }

                function addThumb(name, url, existing) {
                    var $hidden = $('<input type="hidden" name="images[]">').val(name).appendTo($box);
                    var $thumb = $('<div class="iu-thumb">').attr('data-existing', existing ? '1' : '0');
                    var $img = $('<img>').attr('src', url).appendTo($thumb);
                    var $actions = $('<div class="iu-actions">').appendTo($thumb);

                    if (!existing) {
                        $('<button type="button" title="انتقال به ابتدای لیست"><i class="fa-solid fa-angles-right"></i></button>')
                            .on('click', function () {
                                $hidden.prependTo($box);
                                $thumb.prependTo($list);
                                renderBadge();
                            })
                            .appendTo($actions);
                    }

                    $('<button type="button" title="حذف"><i class="fa-solid fa-xmark"></i></button>')
                        .on('click', function () {
                            if (!existing) {
                                // Nothing references this file yet, remove it from disk right away.
                                $.ajax({
                                    url: $box.data('delete-url'),
                                    method: 'POST',
                                    data: {
                                        _method: 'DELETE',
                                        _token: $box.data('csrf'),
                                        folder: $box.data('folder'),
                                        name: name
                                    }
                                });
                            }
                            $hidden.remove();
                            $thumb.remove();
                            renderBadge();
                        })
                        .appendTo($actions);

                    $thumb.on('iu:uploaded', function () {
                        $thumb.removeClass('iu-uploading');
                    });

                    $list.append($thumb);
                    $hidden.appendTo($box);

                    return $thumb;
                }

                // Existing images (edit forms)
                $box.find('.iu-existing').each(function () {
                    addThumb($(this).data('name'), $(this).val(), true);
                    $(this).remove();
                });
                renderBadge();

                function upload(file) {
                    pending++;
                    var fd = new FormData();
                    fd.append('file', file);
                    fd.append('folder', $box.data('folder'));
                    fd.append('_token', $box.data('csrf'));

                    $drop.addClass('iu-disabled');
                    var $thumb = addThumb('', URL.createObjectURL(file), false).addClass('iu-uploading');

                    $.ajax({
                        url: $box.data('upload-url'),
                        method: 'POST',
                        data: fd,
                        processData: false,
                        contentType: false
                    }).done(function (res) {
                        $box.find('input[name="images[]"]').filter(function () { return !this.value; }).first().val(res.name);
                        $thumb.find('img').attr('src', res.url);
                        $thumb.trigger('iu:uploaded');
                        renderBadge();
                    }).fail(function (xhr) {
                        var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.errors && Object.values(xhr.responseJSON.errors)[0])) || 'آپلود تصویر ناموفق بود.';
                        alert(msg);
                        $thumb.trigger('iu:uploaded');
                        $thumb.find('button[title="حذف"]').trigger('click');
                    }).always(function () {
                        pending--;
                        if (pending === 0) {
                            $drop.removeClass('iu-disabled');
                        }
                    });
                }

                $drop.on('click', function () { $file.trigger('click'); });
                $file.on('change', function () {
                    $.each(this.files, function (i, file) { upload(file); });
                    this.value = '';
                });
                $drop.on('dragover', function (e) {
                    e.preventDefault();
                    $drop.addClass('iu-dragover');
                }).on('dragleave', function () {
                    $drop.removeClass('iu-dragover');
                }).on('drop', function (e) {
                    e.preventDefault();
                    $drop.removeClass('iu-dragover');
                    $.each(e.originalEvent.dataTransfer.files, function (i, file) {
                        if (file.type.indexOf('image/') === 0) upload(file);
                    });
                });

                // Block submit while uploads are still in flight.
                $box.closest('form').on('submit', function (e) {
                    if (pending > 0) {
                        e.preventDefault();
                        alert('لطفاً تا پایان آپلود تصاویر صبر کنید.');
                    }
                });
            });
        });
    </script>
@endpush
@endonce
