@props([
    'name', // نام فیلد (الزامی)
    'type' => 'text', // text, email, password, tel, number, url, date, time, datetime-local, search
    'label' => null, // لیبل فیلد
    'labelColor' => null, // رنگ لیبل (می‌تواند string یا array باشد)
    'placeholder' => '', // placeholder
    'placeholderColor' => null, // رنگ placeholder (می‌تواند string یا array باشد)
    'value' => null, // مقدار اولیه
    'required' => false, // آیا الزامی است؟
    'requiredColor' => 'text-red-500', // رنگ علامت الزامی
    'disabled' => false, // آیا غیرفعال است؟
    'readonly' => false, // آیا فقط خواندنی است؟
    'autofocus' => false, // فوکس خودکار
    'autocomplete' => 'off', // auto complete
    'iconHeaderFile' => null, // آیکون (نام آیکون از sprite)
    'icon' => null, // آیکون (نام آیکون از sprite)
    'iconHeader' => false, // آیا آیکون در header نمایش داده شود؟
    'iconPosition' => null, // left یا right
    'iconColorHeader' => null, // رنگ آیکون header (می‌تواند string یا array باشد)
    'textColor' => null, // رنگ متن input (می‌تواند string یا array باشد)
    'iconColor' => null, // رنگ آیکون (می‌تواند string یا array باشد)
    'iconSizeHeader' => 'w-5 h-5', // سایز آیکون header
    'iconSize' => 'w-5 h-5', // سایز آیکون
    'addon' => null, // متن addon (مثل برای ایمیل)
    'addonColor' => null, // رنگ addon (می‌تواند string یا array باشد)
    'addonPosition' => null, // left یا right
    'helperText' => null, // متن راهنما
    'helperTextColor' => null, // رنگ متن راهنما (می‌تواند string یا array باشد)
    'error' => null, // متن خطا (اگر null باشد از  استفاده می‌کند)
    'success' => null, // متن موفقیت
    'size' => 'md', // sm, md, lg
    'rounded' => 'lg', // rounded size
    'variant' => 'default', // default, outlined, filled, flushed, unstyled
    'wireModel' => null, // اگر می‌خواهی wire:model جدا باشه
    'wireModelLive' => false, // آیا wire:model.live باشد؟
    'wireModelDebounce' => null, // زمان debounce
    'wireModelDefer' => false, // آیا wire:model.defer باشد؟
    'wireModelBlur' => false, // آیا wire:model.blur باشد؟
    'wireIgnore' => false, // آیا wire:ignore باشد؟
    'xModel' => null, // اگر می‌خواهی با Alpine.js کار کنه
    'xModelDebounce' => null, // debounce برای
    'onInput' => null, // تابع JavaScript روی input
    'onChange' => null, // تابع JavaScript روی change
    'onFocus' => null, // تابع JavaScript روی focus
    'onBlur' => null, // تابع JavaScript روی blur
    'inputClass' => '', // کلاس‌های اضافی برای input
    'wrapperClass' => '', // کلاس‌های اضافی برای wrapper
    'min' => null, // برای type number و date
    'max' => null, // برای type number و date
    'step' => null, // برای type number
    'rows' => null, // برای type number
    'pattern' => null, // pattern برای validation
    'maxlength' => null, // حداکثر طول
    'minlength' => null, // حداقل طول
    'mask' => null, // mask برای شماره تلفن و ...
    'dir' => 'auto', // جهت متن
    'ltr' => false, // آیا متن LTR باشد؟
    'rtl' => false, // آیا متن RTL باشد؟
    'passwordShowIcon' => null, // آیکون نمایش پسورد (اختیاری)
    'passwordHideIcon' => null, // آیکون مخفی کردن پسورد (اختیاری)
    'passwordIconColor' => null, // رنگ آیکون پسورد (می‌تواند string یا array باشد)
    'passwordTogglePosition' => 'right', // موقعیت دکمه نمایش/مخفی پسورد: left یا right
])

@php
    /**
     * پردازش رنگ‌ها با پشتیبانی از هوشمندی prefix و مقدار پیش‌فرض
     */
    if (!function_exists('processColorClasses')) {
        function processColorClasses($color, $prefix = '', $defaultLight = null, $defaultDark = null)
        {
            // اگر null است، از مقادیر پیش‌فرض استفاده کن
            if (is_null($color)) {
                $light = $defaultLight;
                $dark = $defaultDark;

                // اگر هر دو null باشند، رشته خالی برگردان
                if (is_null($light) && is_null($dark)) {
                    return '';
                }

                // پردازش مقادیر پیش‌فرض
                $result = [];
                if (!empty($light)) {
                    $result[] = $prefix ? $prefix . $light : $light;
                }
                if (!empty($dark)) {
                    $result[] = 'dark:' . ($prefix ? $prefix . $dark : $dark);
                }
                return implode(' ', $result);
            }

            // اگر رنگ string ساده است
            if (is_string($color)) {
                // بررسی کن که آیا کلاس دارای prefix است یا نه
                if (!empty($prefix) && !str_starts_with($color, $prefix) && !str_starts_with($color, 'dark:')) {
                    // اضافه کردن prefix به کل کلاس (ممکن است چندین کلاس باشد)
                    $classes = explode(' ', $color);
                    $processedClasses = [];
                    foreach ($classes as $class) {
                        if (!str_starts_with($class, 'dark:') && !str_starts_with($class, $prefix)) {
                            $processedClasses[] = $prefix . $class;
                        } else {
                            $processedClasses[] = $class;
                        }
                    }
                    return implode(' ', $processedClasses);
                }
                return $color;
            }

            // اگر رنگ array است
            if (is_array($color)) {
                $result = [];

                // حالت light
                $light = $color[0] ?? $defaultLight;
                if (!empty($light)) {
                    $lightClass = $light;
                    // اگر کلاس با prefix شروع نشده، اضافه کن
                    if (!empty($prefix) && !str_starts_with($lightClass, $prefix)) {
                        $lightClass = $prefix . $lightClass;
                    }
                    $result[] = $lightClass;
                }

                // حالت dark
                $dark = $color[1] ?? $defaultDark;
                if (!empty($dark)) {
                    $darkClass = $dark;
                    // حذف prefix‌های احتمالی
                    $darkClass = str_replace(['dark:', $prefix], '', $darkClass);
                    // اضافه کردن prefix صحیح
                    $result[] = 'dark:' . $prefix . $darkClass;
                }

                return trim(implode(' ', $result));
            }

            // برای سایر انواع
            return '';
        }
    }

    // تعیین direction
    $textDirection = 'auto';
    if ($ltr) {
        $textDirection = 'ltr';
    }
    if ($rtl) {
        $textDirection = 'rtl';
    }

    // تعیین کلاس‌های سایز
    $sizeClasses = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-3 py-2.5 text-sm',
        'lg' => 'px-4 py-3 text-base',
    ];

    // تعیین کلاس‌های rounded
    $roundedClasses = [
        'none' => 'rounded-none',
        'sm' => 'rounded-sm',
        'md' => 'rounded-md',
        'lg' => 'rounded-lg',
        'xl' => 'rounded-xl',
        'full' => 'rounded-full',
    ];

    // تعیین کلاس‌های variant
    $variantClasses = [
        'default' => 'border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 
                     focus:border-blue-500 focus:ring-1 focus:ring-blue-500',
        'outlined' => 'border border-gray-200 dark:border-gray-700 bg-transparent 
                      focus:border-blue-500 focus:ring-1 focus:ring-blue-500',
        'filled' => 'border-0 bg-gray-50 dark:bg-gray-800 
                    focus:bg-white dark:focus:bg-gray-700 focus:ring-1 focus:ring-blue-500',
        'flushed' => 'border-0 border-b-2 border-gray-200 dark:border-gray-700 bg-transparent 
                    rounded-none focus:border-blue-500 focus:ring-0 ',
        'unstyled' => 'border-0 bg-transparent text-gray-900 dark:text-white 
                      focus:ring-0',
        'custom' => 'border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 
                      focus:border-blue-500 focus:ring-1 focus:ring-blue-500',
    ];

    // ساختن کلاس‌های نهایی input
    $inputClasses = implode(' ', [
        'w-full',
        $sizeClasses[$size] ?? $sizeClasses['md'],
        $roundedClasses[$rounded] ?? $roundedClasses['lg'],
        $variantClasses[$variant] ?? $variantClasses['default'],
        'transition-all duration-200',
        'disabled:opacity-50 disabled:cursor-not-allowed',
        'read-only:opacity-70 read-only:cursor-default',
        $inputClass,
    ]);

    // ساختن attributes برای wire:model
    $wireModelAttribute = '';
    if ($wireModel) {
        $wireModelAttribute = 'wire:model';
        if ($wireModelLive) {
            $wireModelAttribute .= '.live';
        }
        if ($wireModelDebounce) {
            $wireModelAttribute .= '.debounce.' . $wireModelDebounce . 'ms';
        }
        if ($wireModelDefer) {
            $wireModelAttribute .= '.defer';
        }
        if ($wireModelBlur) {
            $wireModelAttribute .= '.blur';
        }
        $wireModelAttribute .= '="' . $wireModel . '"';
    }

    // ساختن attributes برای x-model
    $xModelAttribute = '';
    if ($xModel) {
        $xModelAttribute = 'x-model';
        if ($xModelDebounce) {
            $xModelAttribute .= '.debounce.' . $xModelDebounce;
        }
        $xModelAttribute .= '="' . $xModel . '"';
    }

    // ساختن event handlers
    $eventAttributes = '';
    if ($onInput) {
        $eventAttributes .= ' x-on:input="' . $onInput . '"';
    }
    if ($onChange) {
        $eventAttributes .= ' x-on:change="' . $onChange . '"';
    }
    if ($onFocus) {
        $eventAttributes .= ' x-on:focus="' . $onFocus . '"';
    }
    if ($onBlur) {
        $eventAttributes .= ' x-on:blur="' . $onBlur . '"';
    }

    // تعیین position آیکون
    $hasLeftIcon = $icon && $iconPosition === 'left' && !is_null($iconPosition);
    $hasRightIcon = $icon && $iconPosition === 'right' && !is_null($iconPosition);
    $hasLeftAddon = $addon && $addonPosition === 'left' && !is_null($addonPosition);
    $hasRightAddon = $addon && $addonPosition === 'right' && !is_null($addonPosition);

    // تعیین اینکه آیا password toggle داریم
    $hasPasswordToggle = $type === 'password';
    $passwordToggleOnLeft = $hasPasswordToggle && $passwordTogglePosition === 'left';
    $passwordToggleOnRight = $hasPasswordToggle && $passwordTogglePosition === 'right';

    // محاسبه padding داینامیک برای هر دو طرف
    $leftPadding = '';
    $rightPadding = '';

    // محاسبه padding سمت چپ
    $leftElementsCount = 0;
    if ($passwordToggleOnLeft) {
        $leftElementsCount++;
    }
    if ($hasLeftAddon) {
        $leftElementsCount++;
    }
    if ($hasLeftIcon) {
        $leftElementsCount++;
    }

    if ($leftElementsCount === 1) {
        if ($passwordToggleOnLeft) {
            $leftPadding = 'pl-12';
        } elseif ($hasLeftAddon) {
            $leftPadding = 'pl-12';
        } elseif ($hasLeftIcon) {
            $leftPadding = 'pl-10';
        }
    } elseif ($leftElementsCount === 2) {
        // چک کردن ترکیب‌های مختلف
        if ($passwordToggleOnLeft && $hasLeftAddon) {
            $leftPadding = 'pl-24'; // toggle + addon
        } elseif ($passwordToggleOnLeft && $hasLeftIcon) {
            $leftPadding = 'pl-20'; // toggle + icon
        } elseif ($hasLeftAddon && $hasLeftIcon) {
            $leftPadding = 'pl-[85px]'; // addon + icon
        }
    } elseif ($leftElementsCount === 3) {
        $leftPadding = 'pl-28'; // toggle + addon + icon
    }

    // محاسبه padding سمت راست
    $rightElementsCount = 0;
    if ($passwordToggleOnRight) {
        $rightElementsCount++;
    }
    if ($hasRightAddon) {
        $rightElementsCount++;
    }
    if ($hasRightIcon) {
        $rightElementsCount++;
    }

    if ($rightElementsCount === 1) {
        if ($passwordToggleOnRight) {
            $rightPadding = 'pr-12';
        } elseif ($hasRightAddon) {
            $rightPadding = 'pr-12';
        } elseif ($hasRightIcon) {
            $rightPadding = 'pr-10';
        }
    } elseif ($rightElementsCount === 2) {
        // چک کردن ترکیب‌های مختلف
        if ($passwordToggleOnRight && $hasRightAddon) {
            $rightPadding = 'pr-24'; // toggle + addon
        } elseif ($passwordToggleOnRight && $hasRightIcon) {
            $rightPadding = 'pr-20'; // toggle + icon
        } elseif ($hasRightAddon && $hasRightIcon) {
            $rightPadding = 'pr-[85px]'; // addon + icon
        }
    } elseif ($rightElementsCount === 3) {
        $rightPadding = 'pr-28'; // toggle + addon + icon
    }

    // اضافه کردن padding به کلاس input
    $inputClasses .= ' ' . trim($leftPadding . ' ' . $rightPadding);

    // کلاس‌های border بر اساس موقعیت
    $borderClasses = [
        'left' => 'border-r border-r-0 rounded-l-lg',
        'right' => 'border-l border-l-0 rounded-r-lg',
    ];

    // تابع برای تولید کلاس addon
    $getAddonClasses = function ($position) use ($borderClasses) {
        return "!px-3 text-gray-500 dark:text-gray-400 text-sm h-full flex items-center {$borderClasses[$position]} ";
    };

    $getAddonPassClasses = function ($position) use ($borderClasses) {
        return "!px-2.5 text-gray-500 dark:text-gray-400 text-sm h-full flex items-center {$borderClasses[$position]}";
    };

    // محاسبه offset برای المان‌های سمت چپ
    $getLeftElementOffset = function ($elementType) use ($passwordToggleOnLeft, $hasLeftAddon, $hasLeftIcon) {
        $offset = 'left-0';
        $countBefore = 0;

        // ترتیب المان‌ها از چپ به راست: password toggle -> addon -> icon
        if ($elementType === 'password-toggle') {
            // اولین المان است
            return 'left-0';
        } elseif ($elementType === 'addon') {
            // المان دوم است، باید offset بر اساس المان قبل حساب شود
            if ($passwordToggleOnLeft) {
                $countBefore++;
            }
            if ($countBefore === 1) {
                return 'left-12';
            }
            return 'left-0';
        } elseif ($elementType === 'icon') {
            // المان سوم است، باید offset بر اساس المان‌های قبل حساب شود
            if ($passwordToggleOnLeft) {
                $countBefore++;
            }
            if ($hasLeftAddon) {
                $countBefore++;
            }

            if ($countBefore === 1) {
                return 'left-12';
            } elseif ($countBefore === 2) {
                // بسته به ترکیب المان‌ها
                if ($passwordToggleOnLeft && $hasLeftAddon) {
                    return 'left-24';
                } else {
                    return 'left-20';
                }
            }
            return 'left-0';
        }

        return $offset;
    };

    // محاسبه offset برای المان‌های سمت راست
    $getRightElementOffset = function ($elementType) use ($passwordToggleOnRight, $hasRightAddon, $hasRightIcon) {
        $offset = 'right-0';
        $countBefore = 0;

        // ترتیب المان‌ها از راست به چپ: password toggle -> addon -> icon
        if ($elementType === 'password-toggle') {
            // اولین المان است
            return 'right-0';
        } elseif ($elementType === 'addon') {
            // المان دوم است
            if ($passwordToggleOnRight) {
                $countBefore++;
            }
            if ($countBefore === 1) {
                return 'right-12';
            }
            return 'right-0';
        } elseif ($elementType === 'icon') {
            // المان سوم است
            if ($passwordToggleOnRight) {
                $countBefore++;
            }
            if ($hasRightAddon) {
                $countBefore++;
            }

            if ($countBefore === 1) {
                return 'right-12';
            } elseif ($countBefore === 2) {
                // بسته به ترکیب المان‌ها
                if ($passwordToggleOnRight && $hasRightAddon) {
                    return 'right-24';
                } else {
                    return 'right-20';
                }
            }
            return 'right-0';
        }

        return $offset;
    };
@endphp

<div class="relative {{ $wrapperClass }}" @if ($wireIgnore) wire:ignore.self @endif
    x-data="{
        showPassword: false,
        inputType: @js($type),
    
        get currentType() {
            if (this.inputType === 'password' && this.showPassword) {
                return 'text';
            }
            return this.inputType;
        },
    
        togglePassword() {
            if (this.inputType === 'password') {
                this.showPassword = !this.showPassword;
            }
        },
    
        // برای mask کردن (مثال: شماره تلفن)
        applyMask(value) {
            @if ($mask === 'phone') let cleaned = value.replace(/\D/g, '');
                if (cleaned.length > 0) {
                    cleaned = cleaned.replace(/^0/, '');
                }
                if (cleaned.length > 0) {
                    cleaned = cleaned.replace(/^(\d{4})(\d{3})(\d{4})/, '$1-$2-$3');
                }
                return cleaned;
            @elseif($mask === 'national_code')
                let cleaned = value.replace(/\D/g, '');
                if (cleaned.length > 3) {
                    cleaned = cleaned.replace(/^(\d{3})(\d+)/, '$1-$2');
                }
                return cleaned;
            @elseif($mask === 'card_number')
                let cleaned = value.replace(/\D/g, '');
                if (cleaned.length > 0) {
                    cleaned = cleaned.match(/.{1,4}/g).join('-');
                }
                return cleaned; @endif
            return value;
        }
    }">

    <!-- Label -->
    @if ($label)
        <label for="{{ $name }}"
            class="block select-none text-sm font-medium {{ processColorClasses($labelColor, '', 'text-gray-700', 'dark:text-gray-300') }} mb-2">
            <div class="flex items-center gap-1">
                @if ($icon && $iconHeader === true)
                    <svg
                        class="{{ $iconSizeHeader }} {{ processColorClasses($iconColorHeader, '', 'text-gray-400', 'dark:text-gray-400') }} fill-transparent">
                        <use xlink:href="#{{ $iconHeaderFile ?? $icon }}"></use>
                    </svg>
                @endif
                <span>{{ $label }}</span>
                @if ($required)
                    <span class="{{ $requiredColor }} text-sm">*</span>
                @endif
            </div>
        </label>
    @endif

    <div class="relative">
        <!-- Password Toggle (سمت چپ) -->
        @if ($passwordToggleOnLeft)
            @php
                $leftToggleOffset = $getLeftElementOffset('password-toggle');
            @endphp
            <div class="absolute inset-y-0 {{ $leftToggleOffset }} flex items-center">
                <span x-on:click="togglePassword"
                    class="{{ $getAddonPassClasses('left') }} {{ processColorClasses($passwordIconColor) }} *:cursor-pointer">
                    @if ($passwordShowIcon && $passwordHideIcon)
                        <svg x-show="!showPassword" class="{{ $iconSize }} fill-transparent">
                            <use xlink:href="#{{ $passwordShowIcon }}"></use>
                        </svg>
                        <svg x-show="showPassword" class="{{ $iconSize }} fill-transparent">
                            <use xlink:href="#{{ $passwordHideIcon }}"></use>
                        </svg>
                    @else
                        <!-- آیکون‌های پیش‌فرض -->
                        <svg x-show="!showPassword" class="{{ $iconSize }}" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" class="{{ $iconSize }}" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    @endif
                </span>
            </div>
        @endif

        <!-- Left Addon -->
        @if ($hasLeftAddon)
            @php
                $leftAddonOffset = $getLeftElementOffset('addon');
            @endphp
            <div class="absolute inset-y-0 {{ $leftAddonOffset }} flex items-center">
                <span class="{{ $getAddonClasses('left') }} {{ processColorClasses($addonColor) }} select-none">
                    {{ $addon }}
                </span>
            </div>
        @endif

        <!-- Left Icon -->
        @if ($hasLeftIcon)
            @php
                $leftIconOffset = $getLeftElementOffset('icon');
            @endphp
            <div class="absolute inset-y-0 {{ $leftIconOffset }} flex items-center pl-3 pointer-events-none">
                <svg
                    class="{{ $iconSize }} {{ processColorClasses($iconColor, '', 'text-gray-400', 'dark:text-gray-400') }} fill-transparent">
                    <use xlink:href="#{{ $icon }}"></use>
                </svg>
            </div>
        @endif

        <!-- Input -->
        @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" placeholder="{{ $placeholder }}"
                @if ($value) value="{{ $value }}" @endif
                @if ($required) required @endif @if ($disabled) disabled @endif
                @if ($readonly) readonly @endif @if ($autofocus) autofocus @endif
                autocomplete="{{ $autocomplete }}" dir="{{ $textDirection }}"
                @if ($minlength) minlength="{{ $minlength }}" @endif
                @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                @if ($pattern) pattern="{{ $pattern }}" @endif {!! $wireModelAttribute !!}
                {!! $xModelAttribute !!} {!! $eventAttributes !!} :type="currentType" rows="{{ $rows ?? 3 }}"
                class="{{ $inputClasses }} {{ processColorClasses($textColor, '', 'text-gray-900', 'dark:text-white') }} {{ processColorClasses($placeholderColor, 'placeholder:', 'text-gray-500', 'text-gray-400') }} resize-none {{ $disabled ? 'cursor-not-allowed' : '' }}">{{ old($name, $value) }}</textarea>
        @else
            <input id="{{ $name }}" name="{{ $name }}"
                type="{{ $type === 'password' ? 'password' : $type }}" :type="currentType"
                placeholder="{{ $placeholder }}"
                @if ($value && $type !== 'password') value="{{ $value }}" @endif
                @if ($required) required @endif @if ($disabled) disabled @endif
                @if ($readonly) readonly @endif @if ($autofocus) autofocus @endif
                autocomplete="{{ $autocomplete }}" dir="{{ $textDirection }}"
                @if ($min) min="{{ $min }}" @endif
                @if ($max) max="{{ $max }}" @endif
                @if ($step) step="{{ $step }}" @endif
                @if ($minlength) minlength="{{ $minlength }}" @endif
                @if ($maxlength) maxlength="{{ $maxlength }}" @endif
                @if ($pattern) pattern="{{ $pattern }}" @endif {!! $wireModelAttribute !!}
                {!! $xModelAttribute !!} {!! $eventAttributes !!}
                @if ($mask) x-on:input="$event.target.value = applyMask($event.target.value)" @endif
                class="{{ $inputClasses }} {{ processColorClasses($textColor, '', 'text-gray-900', 'dark:text-white') }} {{ processColorClasses($placeholderColor, 'placeholder:', 'text-gray-500', 'text-gray-400') }} {{ $disabled ? 'cursor-not-allowed' : '' }}" />
        @endif

        <!-- Right Icon -->
        @if ($hasRightIcon)
            @php
                $rightIconOffset = $getRightElementOffset('icon');
            @endphp
            <div class="absolute inset-y-0 {{ $rightIconOffset }} flex items-center pr-3 pointer-events-none">
                <svg
                    class="{{ $iconSize }} {{ processColorClasses($iconColor, '', 'text-gray-400', 'dark:text-gray-400') }} fill-transparent">
                    <use xlink:href="#{{ $icon }}"></use>
                </svg>
            </div>
        @endif

        <!-- Right Addon -->
        @if ($hasRightAddon)
            @php
                $rightAddonOffset = $getRightElementOffset('addon');
            @endphp
            <div class="absolute inset-y-0 {{ $rightAddonOffset }} flex items-center">
                <span class="{{ $getAddonClasses('right') }} {{ processColorClasses($addonColor) }} select-none">
                    {{ $addon }}
                </span>
            </div>
        @endif

        <!-- Password Toggle (سمت راست) -->
        @if ($passwordToggleOnRight)
            @php
                $rightToggleOffset = $getRightElementOffset('password-toggle');
            @endphp
            <div class="absolute inset-y-0 {{ $rightToggleOffset }} flex items-center">
                <span x-on:click="togglePassword"
                    class="{{ $getAddonPassClasses('right') }} {{ processColorClasses($passwordIconColor) }} *:cursor-pointer">
                    @if ($passwordShowIcon && $passwordHideIcon)
                        <svg x-show="!showPassword" class="{{ $iconSize }} fill-transparent">
                            <use xlink:href="#{{ $passwordShowIcon }}"></use>
                        </svg>
                        <svg x-show="showPassword" class="{{ $iconSize }} fill-transparent">
                            <use xlink:href="#{{ $passwordHideIcon }}"></use>
                        </svg>
                    @else
                        <!-- آیکون‌های پیش‌فرض -->
                        <svg x-show="!showPassword" class="{{ $iconSize }}" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" class="{{ $iconSize }}" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    @endif
                </span>
            </div>
        @endif

        <!-- Clear Button (برای زمانی که مقدار دارد) -->
        {{-- @if ($wireModel && $type !== 'password')
            @php
                $clearButtonClasses =
                    'absolute inset-y-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300';
                $clearButtonPosition = 'right-0';

                // محاسبه موقعیت clear button بر اساس المان‌های موجود
                $rightElementsTotal = 0;
                if ($passwordToggleOnRight) {
                    $rightElementsTotal++;
                }
                if ($hasRightAddon) {
                    $rightElementsTotal++;
                }
                if ($hasRightIcon) {
                    $rightElementsTotal++;
                }

                if ($rightElementsTotal === 1) {
                    $clearButtonPosition = 'right-12';
                } elseif ($rightElementsTotal === 2) {
                    $clearButtonPosition = 'right-20';
                } elseif ($rightElementsTotal === 3) {
                    $clearButtonPosition = 'right-28';
                }
            @endphp

            <button type="button" x-show="$wire.{{ $wireModel }}"
                x-on:click="$wire.set('{{ $wireModel }}', '')"
                class="{{ $clearButtonClasses }} {{ $clearButtonPosition }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif --}}
    </div>

    <!-- Helper Text -->
    @if ($helperText)
        <p class="mt-1 text-xs {{ processColorClasses($helperTextColor, '', 'text-gray-500', 'dark:text-gray-400') }}">
            {{ $helperText }}</p>
    @endif

    <!-- Error Message -->
    @if ($error)
        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $error }}</p>
    @else
        @error($name)
            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
    @endif

    <!-- Success Message -->
    @if ($success)
        <p class="mt-1 text-xs text-green-600 dark:text-green-400">{{ $success }}</p>
    @endif

    <!-- Character Counter (اگر maxlength وجود دارد) -->
    @if ($maxlength && ($wireModel || $xModel))
        <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 text-left"
            x-show="$wire.{{ $wireModel }} || {{ $xModel ? $xModel . '.length' : 'false' }}">
            <span x-text="($wire.{{ $wireModel }} || {{ $xModel ? $xModel : '""' }}).length"></span>
            / {{ $maxlength }}
        </div>
    @endif

    <style>
        input {
            outline: none;
        }

        input:focus {
            outline: none;
        }

        input:focus-visible {
            outline: none;
        }

        textarea {
            outline: none;
        }

        textarea:focus {
            outline: none;
        }

        textarea:focus-visible {
            outline: none;
        }

        /* جلوگیری از انتخاب متن در دکمه‌ها */
        button {
            user-select: none;
        }

        /* استایل دکمه password toggle */
        button[type="button"][x-on\\:click="togglePassword"] {
            cursor: pointer;
            transition: all 0.2s;
        }

        button[type="button"][x-on\\:click="togglePassword"]:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .dark button[type="button"][x-on\\:click="togglePassword"]:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
    </style>
</div>
