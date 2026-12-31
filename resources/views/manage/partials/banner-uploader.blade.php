@push('styles')
    <style>
        .bu-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 28px 16px;
            text-align: center;
            cursor: pointer;
            color: #64748b;
            background: #f8fafc;
            transition: all .15s ease-in-out;
        }

        .bu-box:hover,
        .bu-box.bu-dragover {
            border-color: #0d9488;
            color: #0d9488;
            background: #f0fdfa;
        }

        .bu-thumb {
            position: relative;
            width: 100%;
            max-width: 420px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            background: #fff;
            margin-top: 12px;
        }

        .bu-thumb img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }

        .bu-thumb.bu-uploading img {
            opacity: .35;
        }

        .bu-thumb.bu-uploading::after {
            content: "\f1ce";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bu-spin 1s linear infinite;
            color: #0d9488;
            font-size: 1.6rem;
        }

        @keyframes bu-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .bu-remove {
            position: absolute;
            top: 8px;
            left: 8px;
            border: none;
            border-radius: 8px;
            background: rgba(15, 23, 42, .75);
            color: #fff;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bu-remove:hover {
            background: #dc2626;
        }
    </style>
@endpush

<div class="banner-uploader"
     data-folder="{{ $folder }}"
     data-upload-url="{{ route('manage.upload-image') }}"
     data-delete-url="{{ route('manage.upload-image.destroy') }}"
     data-csrf="{{ csrf_token() }}">
    <div class="bu-box">
        <i class="fa-solid fa-image fa-2x mb-2 d-block"></i>
        برای افزودن تصویر بنر کلیک کنید یا فایل را همین‌جا رها کنید
        <div class="form-text mt-1 mb-0">jpg, png, webp - حداکثر ۴ مگابایت</div>
    </div>
    <input type="file" accept="image/*" hidden>
    <div class="bu-list"></div>
    @if(!empty($existing))
        <input type="hidden" name="banner_image" value="{{ $existing }}">
    @endif
</div>

@once
    @push('scripts')
        <script>
            $(function() {
                $('.banner-uploader').each(function() {
                    var $box = $(this);
                    var $boxDrop = $box.find('.bu-box');
                    var $file = $box.find('input[type=file]');
                    var $list = $box.find('.bu-list');

                    function setHidden(value) {
                        var $hidden = $box.find('input[name="banner_image"]');
                        if (!value) {
                            // حذف بنر: فلگ حذف به سرور ارسال می‌شود
                            if (!$hidden.length) {
                                $hidden = $('<input type="hidden" name="remove_banner" value="1">').appendTo($box);
                            } else {
                                $hidden.attr('name', 'remove_banner').val('1');
                            }
                        } else {
                            $box.find('input[name="remove_banner"]').remove();
                            if (!$hidden.length) {
                                $hidden = $('<input type="hidden" name="banner_image">').appendTo($box);
                            }
                            $hidden.val(value);
                        }
                    }

                    function showThumb(name, url) {
                        $list.empty();
                        var $thumb = $('<div class="bu-thumb">');
                        $('<img>').attr('src', url).appendTo($thumb);
                        $('<button type="button" class="bu-remove" title="حذف"><i class="fa-solid fa-xmark"></i></button>')
                            .on('click', function() {
                                // اگر فایل هنوز در دیسک ذخیره شده و به محصول وصل نشده، همان‌جا حذف شود
                                var current = $box.find('input[name="banner_image"]').val();
                                var savedBanner = @json($product->banner_image ?? null);
                                if (current && current !== savedBanner) {
                                    $.ajax({
                                        url: $box.data('delete-url'),
                                        method: 'POST',
                                        data: {
                                            _method: 'DELETE',
                                            _token: $box.data('csrf'),
                                            folder: $box.data('folder'),
                                            name: current
                                        }
                                    });
                                }
                                $list.empty();
                                setHidden('');
                            })
                            .appendTo($thumb);
                        $list.append($thumb);
                    }

                    // نمایش بنر موجود (ویرایش)
                    @if(!empty($existing))
                        showThumb('{{ $existing }}', '{{ asset("images/" . $folder . "/" . $existing) }}');
                    @endif

                    function upload(file) {
                        var fd = new FormData();
                        fd.append('file', file);
                        fd.append('folder', $box.data('folder'));
                        fd.append('_token', $box.data('csrf'));

                        $boxDrop.addClass('bu-disabled');
                        var $thumb = $('<div class="bu-thumb bu-uploading">');
                        $('<img>').attr('src', URL.createObjectURL(file)).appendTo($thumb);
                        $list.empty().append($thumb);

                        $.ajax({
                            url: $box.data('upload-url'),
                            method: 'POST',
                            data: fd,
                            processData: false,
                            contentType: false
                        }).done(function(res) {
                            // فایل بنر قبلی که در فرم قبلی ذخیره شده، بعد از ذخیره محصول حذف می‌شود
                            $thumb.removeClass('bu-uploading');
                            $thumb.find('img').attr('src', res.url);
                            setHidden(res.name);
                        }).fail(function(xhr) {
                            var msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.errors && Object.values(xhr.responseJSON.errors)[0])) || 'آپلود بنر ناموفق بود.';
                            alert(msg);
                            $list.empty();
                        }).always(function() {
                            $boxDrop.removeClass('bu-disabled');
                        });
                    }

                    $boxDrop.on('click', function() {
                        $file.trigger('click');
                    });
                    $file.on('change', function() {
                        if (this.files[0]) upload(this.files[0]);
                        this.value = '';
                    });
                    $boxDrop.on('dragover', function(e) {
                        e.preventDefault();
                        $boxDrop.addClass('bu-dragover');
                    }).on('dragleave drop', function(e) {
                        e.preventDefault();
                        $boxDrop.removeClass('bu-dragover');
                        if (e.type === 'drop' && e.originalEvent.dataTransfer.files[0]) {
                            upload(e.originalEvent.dataTransfer.files[0]);
                        }
                    });
                });
            });
        </script>
    @endpush
@endonce
