@if ($cookie && ($cookie->status ?? 0) == \App\Constants\Status::ENABLE)
    {{-- Admin → Settings → Cookie. Shown until the visitor accepts or declines; analytics only loads after "Accept". --}}
    <div class="chts-cookie" role="dialog" aria-live="polite" aria-label="@lang('Cookie consent')" hidden>
        <div class="chts-cookie-icon" aria-hidden="true"><i class="fas fa-cookie-bite"></i></div>
        <div class="chts-cookie-body">
            <p class="chts-cookie-text">{{ strip_tags($cookie->short_desc ?? '') ?: __('We use cookies to improve your experience.') }}</p>
            <div class="chts-cookie-actions">
                <button type="button" class="chts-cookie-accept">@lang('Accept')</button>
                <button type="button" class="chts-cookie-decline">@lang('Decline')</button>
                <a href="{{ route('privacy.policy') }}#cookies" class="chts-cookie-more">@lang('Cookie policy')</a>
            </div>
        </div>
    </div>

    <style>
        .chts-cookie {
            position: fixed;
            left: 30px;
            bottom: 30px;
            z-index: 9999;
            display: flex;
            gap: 16px;
            align-items: flex-start;
            max-width: 400px;
            padding: 22px 24px;
            border-radius: 20px;
            background: #1c1c1c;
            border: 1px solid rgb(255 255 255 / .08);
            box-shadow: 0 20px 50px rgb(0 0 0 / .35);
            color: #fff;
            transform: translateY(20px);
            opacity: 0;
            transition: opacity .4s ease, transform .4s ease;
        }

        .chts-cookie.is-visible {
            transform: translateY(0);
            opacity: 1;
        }

        body.light .chts-cookie {
            background: #fff;
            color: #111;
            border-color: rgb(0 0 0 / .08);
        }

        .chts-cookie-icon {
            font-size: 22px;
            color: #ddf160;
            line-height: 1;
            padding-top: 2px;
        }

        .chts-cookie-text {
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 14px;
            opacity: .85;
        }

        .chts-cookie-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .chts-cookie-accept {
            background: #ddf160;
            color: #000;
            border: 0;
            border-radius: 30px;
            padding: 8px 22px;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            cursor: pointer;
            transition: opacity .3s;
        }

        .chts-cookie-accept:hover {
            opacity: .85;
        }

        .chts-cookie-decline {
            background: transparent;
            color: inherit;
            border: 1px solid rgb(150 150 150 / .5);
            border-radius: 30px;
            padding: 7px 20px;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            cursor: pointer;
            transition: border-color .3s;
        }

        .chts-cookie-decline:hover {
            border-color: #ddf160;
        }

        .chts-cookie-actions {
            flex-wrap: wrap;
        }

        .chts-cookie-more {
            font-size: 13px;
            text-decoration: underline;
            opacity: .8;
        }

        @media (max-width: 575px) {
            .chts-cookie {
                left: 12px;
                right: 12px;
                bottom: 12px;
                max-width: none;
                padding: 14px 16px;
                gap: 12px;
                border-radius: 16px;
            }

            .chts-cookie-icon {
                display: none;
            }

            .chts-cookie-text {
                font-size: 13px;
                line-height: 1.5;
                margin-bottom: 10px;
            }

            .chts-cookie-actions {
                gap: 10px;
            }

            .chts-cookie-accept,
            .chts-cookie-decline {
                padding: 6px 16px;
                font-size: 12px;
            }

            .chts-cookie-more {
                font-size: 12px;
            }
        }
    </style>

    <script>
        (function() {
            "use strict";
            var banner = document.querySelector('.chts-cookie');
            if (!banner) return;

            var cookies = '; ' + document.cookie;
            var decided = cookies.indexOf('; chts_cookie_consent=') !== -1 || cookies.indexOf('; chts_cookie_accepted=1') !== -1;
            if (decided) {
                banner.remove();
                return;
            }

            var remember = function(value) {
                document.cookie = 'chts_cookie_consent=' + value + '; max-age=' + (60 * 60 * 24 * 365) + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
                banner.classList.remove('is-visible');
                setTimeout(function() {
                    banner.remove();
                }, 400);
            };

            banner.hidden = false;
            setTimeout(function() {
                banner.classList.add('is-visible');
            }, 1500);

            banner.querySelector('.chts-cookie-accept').addEventListener('click', function() {
                remember('granted');
                if (typeof window.chtsLoadAnalytics === 'function') window.chtsLoadAnalytics();
            });

            banner.querySelector('.chts-cookie-decline').addEventListener('click', function() {
                remember('denied');
            });
        })();
    </script>
@endif
