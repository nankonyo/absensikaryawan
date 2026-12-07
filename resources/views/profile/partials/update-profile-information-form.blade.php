<section x-data="avatarCapture()">
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="flex items-center gap-4">
            <div class="relative h-20 w-20 shrink-0">
                <img x-ref="previewImage" x-show="previewUrl" x-cloak :src="previewUrl || ''" alt="{{ $user->name }}"
                     class="h-20 w-20 rounded-full object-cover border border-gray-200">
                <div x-show="!previewUrl" class="h-20 w-20 rounded-full bg-gray-200 flex items-center justify-center text-2xl font-bold text-gray-500 overflow-hidden">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-20 w-20 rounded-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
            </div>

            <div class="flex-1">
                <x-input-label for="avatar" :value="__('ui.avatar_face_reference')" />
                <input id="avatar" name="avatar" type="file" accept="image/*" x-ref="file" @change="onFileChange($event)"
                       class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-700">
                <button type="button" @click="openCamera()"
                        class="mt-2 inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.66-.9l.82-1.2A2 2 0 0110.07 4h3.86a2 2 0 011.66.9l.82 1.2a2 2 0 001.66.9H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <circle cx="12" cy="13" r="3.5" stroke-linecap="round"/>
                    </svg>
                    {{ __('ui.avatar_take_photo') }}
                </button>
                <p class="mt-1 text-xs text-gray-500">{{ $user->avatar ? __('ui.avatar_keep_help') : __('ui.avatar_help') }}</p>
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    <div x-show="cameraOpen" x-cloak
         class="fixed inset-0 z-[70] flex items-center justify-center bg-black/70 p-4"
         @keydown.escape.window="cameraOpen && closeCamera()">
        <div class="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl" @click.outside="closeCamera()">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <h3 class="text-base font-semibold text-gray-900">{{ __('ui.avatar_camera_title') }}</h3>
                <button type="button" @click="closeCamera()" class="rounded-full p-1 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700" aria-label="{{ __('ui.avatar_camera_cancel') }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-5">
                <div class="relative mx-auto aspect-square w-full max-w-sm overflow-hidden rounded-xl bg-black">
                    <video x-ref="video" x-show="!captured" autoplay playsinline muted
                           class="h-full w-full object-cover"></video>
                    <img x-show="captured" x-cloak :src="capturedUrl || ''" alt="{{ __('ui.avatar_camera_title') }}"
                         class="h-full w-full object-cover">

                    <p x-show="error" x-cloak class="absolute inset-0 flex items-center justify-center bg-black/70 p-4 text-center text-sm text-white" x-text="error"></p>
                </div>

                <p class="mt-3 text-center text-xs text-gray-500">{{ __('ui.avatar_camera_help') }}</p>

                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                    <template x-if="!captured">
                        <button type="button" @click="capture()" :disabled="!!error"
                                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
                            {{ __('ui.capture_photo') }}
                        </button>
                    </template>
                    <template x-if="captured">
                        <button type="button" @click="retake()"
                                class="rounded-lg bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-300">
                            {{ __('ui.retake_photo') }}
                        </button>
                    </template>
                    <template x-if="captured">
                        <button type="button" @click="usePhoto()"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                            {{ __('ui.avatar_camera_use') }}
                        </button>
                    </template>
                    <button type="button" @click="closeCamera()"
                            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                        {{ __('ui.avatar_camera_cancel') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <canvas x-ref="canvas" class="hidden"></canvas>
</section>

<script>
    function avatarCapture() {
        return {
            cameraOpen: false,
            captured: false,
            stream: null,
            previewUrl: null,
            capturedUrl: null,
            capturedBlob: null,
            error: '',

            async openCamera() {
                this.error = '';
                this.captured = false;
                this.capturedUrl = null;
                this.capturedBlob = null;

                if (!window.isSecureContext || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    this.error = window.isSecureContext
                        ? @json(__('ui.camera_unsupported'))
                        : @json(__('ui.camera_insecure_context'));
                    this.cameraOpen = true;
                    return;
                }

                this.cameraOpen = true;
                await this.$nextTick();

                try {
                    this.stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: 'user',
                            width: { ideal: 720 },
                            height: { ideal: 720 },
                        },
                        audio: false,
                    });

                    const video = this.$refs.video;
                    if (video) {
                        video.srcObject = this.stream;
                        await video.play().catch(function () {});
                    }
                } catch (e) {
                    this.error = @json(__('ui.camera_error', ['message' => '__MSG__']))
                        .replace('__MSG__', (e && e.message) ? e.message : e);
                }
            },

            capture() {
                const video = this.$refs.video;
                const canvas = this.$refs.canvas;

                if (!video || !video.videoWidth || !canvas) {
                    return;
                }

                const size = Math.min(video.videoWidth, video.videoHeight);
                const sx = (video.videoWidth - size) / 2;
                const sy = (video.videoHeight - size) / 2;

                canvas.width = size;
                canvas.height = size;

                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, sx, sy, size, size, 0, 0, size, size);

                this.capturedUrl = canvas.toDataURL('image/jpeg', 0.9);
                this.captured = true;

                canvas.toBlob((blob) => {
                    if (blob) {
                        this.capturedBlob = new File([blob], 'avatar-' + Date.now() + '.jpg', { type: 'image/jpeg' });
                    }
                }, 'image/jpeg', 0.9);
            },

            retake() {
                this.captured = false;
                this.capturedUrl = null;
                this.capturedBlob = null;
            },

            usePhoto() {
                if (!this.capturedBlob || !this.$refs.file) {
                    return;
                }

                try {
                    const transfer = new DataTransfer();
                    transfer.items.add(this.capturedBlob);
                    this.$refs.file.files = transfer.files;
                    this.previewUrl = this.capturedUrl;
                    this.closeCamera(false);
                } catch (e) {
                    this.error = (e && e.message) ? e.message : String(e);
                }
            },

            closeCamera(reset = true) {
                this.stopStream();
                this.cameraOpen = false;

                if (reset) {
                    this.captured = false;
                    this.capturedUrl = null;
                    this.capturedBlob = null;
                    this.error = '';
                }
            },

            stopStream() {
                if (this.stream) {
                    this.stream.getTracks().forEach(function (track) { track.stop(); });
                    this.stream = null;
                }

                if (this.$refs.video) {
                    this.$refs.video.srcObject = null;
                }
            },

            onFileChange(event) {
                const file = event.target.files && event.target.files[0];
                if (file) {
                    this.previewUrl = URL.createObjectURL(file);
                }
            },
        };
    }
</script>
