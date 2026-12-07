<script src="{{ asset('js/ia-progress.js') }}?v={{ @filemtime(public_path('js/ia-progress.js')) }}"></script>
<script src="{{ asset('js/alpine-spa.js') }}?v={{ @filemtime(public_path('js/alpine-spa.js')) }}"></script>
@auth
    @php($pusherKey = config('broadcasting.connections.pusher.key'))
    @if($pusherKey)
        <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    @endif
    <script>
            window.rstNotificationConfig = {
                key: @json($pusherKey),
                cluster: @json(config('broadcasting.connections.pusher.options.cluster', 'ap1')),
                channel: @json(config('broadcasting.channel', 'rst-notify')),
                userId: {{ (int) auth()->id() }},
                recentUrl: @json(route('notifications.recent')),
                readBaseUrl: @json(url('/notifications')),
            };

            window.notificationBell = function () {
                return {
                    open: false,
                    items: [],
                    unread: 0,
                    pusher: null,
                    init() {
                        this.load();
                        this.subscribe();
                    },
                    csrf() {
                        return document.querySelector('meta[name="csrf-token"]')?.content || '';
                    },
                    async load() {
                        try {
                            const response = await fetch(window.rstNotificationConfig.recentUrl, {
                                headers: { 'Accept': 'application/json' },
                            });
                            const data = await response.json();
                            this.items = data.items || [];
                            this.unread = data.unread || 0;
                        } catch (error) {
                            console.warn('Gagal memuat notifikasi.', error);
                        }
                    },
                    subscribe() {
                        const config = window.rstNotificationConfig;
                        if (!config || !config.key || !window.Pusher) {
                            return;
                        }
                        try {
                            this.pusher = new Pusher(config.key, { cluster: config.cluster, forceTLS: true });
                            const channel = this.pusher.subscribe(config.channel);
                            channel.bind('notify-event', (payload) => {
                                if (payload.receiver_user_ids && config.userId && !payload.receiver_user_ids.includes(config.userId)) {
                                    return;
                                }
                                this.items.unshift({
                                    id: payload.notification_id,
                                    title: payload.title || 'Notifikasi',
                                    message: payload.content || '',
                                    url: payload.url || null,
                                    is_read: false,
                                    created_at: payload.created_at || 'baru',
                                });
                                this.unread += 1;
                                if (window.showToast) {
                                    window.showToast(payload.title ? payload.title + ' — ' + payload.content : payload.content);
                                }
                            });
                        } catch (error) {
                            console.warn('Pusher tidak dapat diinisialisasi.', error);
                        }
                    },
                    async markRead(item) {
                        if (!item || item.is_read) {
                            return;
                        }
                        try {
                            await fetch(window.rstNotificationConfig.readBaseUrl + '/' + item.id + '/read', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': this.csrf(),
                                },
                            });
                            item.is_read = true;
                            this.unread = Math.max(0, this.unread - 1);
                        } catch (error) {
                            console.warn('Gagal menandai notifikasi.', error);
                        }
                    },
                    async markAll() {
                        try {
                            await fetch(window.rstNotificationConfig.readBaseUrl + '/read-all', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': this.csrf(),
                                },
                            });
                            this.items.forEach((item) => { item.is_read = true; });
                            this.unread = 0;
                        } catch (error) {
                            console.warn('Gagal menandai semua notifikasi.', error);
                        }
                    },
                };
            };
        </script>
@endauth
@if (config('app.asset_mode') === 'cdn')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        blue: {
                            50: '#FDF2F3',
                            100: '#FBE7E8',
                            200: '#F5C9CC',
                            300: '#EDA2A7',
                            400: '#E2757B',
                            500: '#D95B62',
                            600: '#D34B52',
                            700: '#B33C43',
                            800: '#943139',
                            900: '#7A2A31',
                        },
                    },
                },
            },
        };
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('css/app-custom.css') }}?v={{ @filemtime(public_path('css/app-custom.css')) }}">

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastr@2.1.4/build/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <script type="module" src="{{ asset('cdn/app.js') }}?v={{ @filemtime(public_path('cdn/app.js')) }}"></script>
@else
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endif

<style>
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        background: #fff;
        box-sizing: border-box;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
        padding-right: 32px;
        color: #0f172a;
        font-size: 0.875rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 20px;
        line-height: 36px;
    }
    .select2-container--default .select2-selection--multiple {
        min-height: 38px;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        background: #fff;
        padding: 3px 6px;
        box-sizing: border-box;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 9999px;
        padding: 1px 8px;
        margin: 1px 4px 1px 0;
        color: #334155;
        font-size: 0.75rem;
        line-height: 20px;
    }
    .select2-container--default .select2-selection--multiple .select2-search--inline .select2-search__field {
        margin-top: 2px;
        font-size: 0.875rem;
        height: 28px;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94a3b8;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #60a5fa;
        box-shadow: 0 0 0 4px #dbeafe;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.12);
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 8px 10px;
        font-size: 0.875rem;
        outline: none;
    }
    .select2-container--default .select2-results__option {
        padding: 8px 12px;
        font-size: 0.875rem;
    }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: #D34B52;
    }
    .select2-container { max-width: 100%; }
    .rst-s2-rounded-lg .select2-selection--single,
    .rst-s2-rounded-lg .select2-selection--multiple { border-radius: 0.5rem !important; }
    .rst-s2-rounded-md .select2-selection--single,
    .rst-s2-rounded-md .select2-selection--multiple { border-radius: 0.375rem !important; }
    .rst-s2-tall .select2-selection--single { height: 42px !important; }
    .rst-s2-tall .select2-selection--single .select2-selection__rendered { line-height: 40px !important; }
    .rst-s2-tall .select2-selection--single .select2-selection__arrow { height: 40px !important; }
    .rst-s2-tall .select2-selection--multiple { min-height: 42px !important; }
    .rst-s2-compact .select2-selection--single { height: 34px !important; }
    .rst-s2-compact .select2-selection--single .select2-selection__rendered { line-height: 32px !important; }
    .rst-s2-compact .select2-selection--single .select2-selection__arrow { height: 32px !important; }
    .rst-s2-compact .select2-selection--multiple { min-height: 34px !important; }
</style>
<script>
    window.rstSelect2OptionsUrl = @json(route('internal.ajax.options'));
</script>
<script defer src="{{ asset('js/select2-init.js') }}?v={{ @filemtime(public_path('js/select2-init.js')) }}"></script>
