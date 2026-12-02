<x-admin-layout>
    <div
        class="mx-auto max-w-7xl space-y-6 text-boss-ivory"
        x-data="{
            open: false,
            selected: null,
            deleteDialog: {
                open: false,
                form: null,
                name: '',
                email: '',
                message: '',
                submitting: false,
            },
            openApplicationDeleteDialog(event, application = null) {
                if (application) {
                    this.selected = application;
                }

                this.deleteDialog.open = true;
                this.deleteDialog.form = event.target.closest('form');
                this.deleteDialog.name = application?.name || this.selected?.name || '';
                this.deleteDialog.email = application?.email || this.selected?.email || '';
                this.deleteDialog.message = application?.delete_warning || this.selected?.delete_warning || '';
                this.deleteDialog.submitting = false;
            },
            closeApplicationDeleteDialog() {
                if (this.deleteDialog.submitting) {
                    return;
                }

                this.deleteDialog.open = false;
                this.deleteDialog.form = null;
                this.deleteDialog.name = '';
                this.deleteDialog.email = '';
                this.deleteDialog.message = '';
            },
            confirmApplicationDelete() {
                if (! this.deleteDialog.form) {
                    return;
                }

                this.deleteDialog.submitting = true;
                HTMLFormElement.prototype.submit.call(this.deleteDialog.form);
            },
        }"
        @keydown.escape.window="deleteDialog.open ? closeApplicationDeleteDialog() : open = false"
    >

        {{-- Backdrop --}}
        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition-opacity ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm"
            @click="open = false"
        ></div>

        {{-- Slide-over panel --}}
        <div
            x-show="open"
            x-cloak
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="translate-x-full"
            class="fixed inset-y-0 right-0 z-50 flex w-full flex-col border-l border-white/[0.06] bg-[#0d0e14] shadow-2xl sm:max-w-2xl"
        >
            <template x-if="selected">
                <div class="flex h-full flex-col">

                    {{-- Panel header --}}
                    <div class="flex shrink-0 items-center justify-between border-b border-white/[0.06] px-6 py-5">
                        <div class="flex items-center gap-4">
                            <div
                                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-boss-gold/25 bg-boss-gold/10 font-display text-base text-boss-gold"
                                x-text="selected.name.charAt(0).toUpperCase()"
                            ></div>
                            <div>
                                <h2 class="font-display text-lg font-semibold text-boss-ivory" x-text="selected.name"></h2>
                                <p class="text-sm text-boss-ivory/45" x-text="selected.email"></p>
                            </div>
                        </div>
                        <button
                            @click="open = false"
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-white/[0.06] text-boss-ivory/50 transition hover:border-white/[0.12] hover:text-boss-ivory"
                            aria-label="Close"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Scrollable body --}}
                    <div class="flex-1 space-y-5 overflow-y-auto px-6 py-6">

                        {{-- Status + date --}}
                        <div class="flex flex-wrap items-center gap-3">
                            <span
                                class="rounded-full px-3 py-1 text-xs font-medium capitalize"
                                :class="selected.status === 'pending'
                                    ? 'bg-boss-gold/10 text-boss-gold'
                                    : (selected.status === 'approved'
                                        ? 'bg-green-400/10 text-green-300'
                                        : 'bg-red-400/10 text-red-300')"
                                x-text="selected.status"
                            ></span>
                            <span class="text-xs text-boss-ivory/38">
                                Submitted <span x-text="selected.created_at"></span>
                            </span>
                            <template x-if="selected.reviewed_by">
                                <span class="text-xs text-boss-ivory/38">
                                    &middot; Reviewed by <span x-text="selected.reviewed_by"></span>
                                </span>
                            </template>
                            <template x-if="selected.referrer_name">
                                <span class="rounded-full border border-boss-gold/15 bg-boss-gold/10 px-2.5 py-1 text-[0.65rem] text-boss-gold">
                                    Referred by <span x-text="selected.referrer_name"></span>
                                </span>
                            </template>
                            <template x-if="selected.referral_reward_label">
                                <span class="rounded-full border border-white/[0.06] bg-white/[0.03] px-2.5 py-1 text-[0.65rem] text-boss-ivory/45" x-text="selected.referral_reward_label"></span>
                            </template>
                        </div>

                        {{-- Contact details --}}
                        <div class="rounded-xl border border-white/[0.06] bg-white/[0.025] p-5">
                            <p class="mb-4 text-[0.68rem] uppercase tracking-[0.14em] text-boss-ivory/35">Contact Information</p>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <p class="text-[0.65rem] uppercase tracking-[0.12em] text-boss-ivory/28">Email</p>
                                    <p class="mt-1 break-all text-sm text-boss-ivory/80" x-text="selected.email"></p>
                                </div>
                                <template x-if="selected.phone">
                                    <div>
                                        <p class="text-[0.65rem] uppercase tracking-[0.12em] text-boss-ivory/28">Phone</p>
                                        <p class="mt-1 text-sm text-boss-ivory/80" x-text="selected.phone"></p>
                                    </div>
                                </template>
                                <template x-if="selected.social_handle">
                                    <div>
                                        <p class="text-[0.65rem] uppercase tracking-[0.12em] text-boss-ivory/28">Social Handle</p>
                                        <p class="mt-1 text-sm text-boss-ivory/80" x-text="selected.social_handle"></p>
                                    </div>
                                </template>
                                <template x-if="selected.experience_level">
                                    <div>
                                        <p class="text-[0.65rem] uppercase tracking-[0.12em] text-boss-ivory/28">Experience Level</p>
                                        <p class="mt-1 text-sm capitalize text-boss-ivory/80" x-text="selected.experience_level"></p>
                                    </div>
                                </template>
                            </div>
                            <template x-if="selected.age_confirmed">
                                <div class="mt-4 flex items-center gap-2 border-t border-white/[0.04] pt-4">
                                    <svg class="h-3.5 w-3.5 text-boss-gold" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-xs text-boss-gold/80">18+ age confirmed</span>
                                </div>
                            </template>
                            <template x-if="selected.terms_accepted_at">
                                <div class="mt-3 rounded-lg border border-emerald-700/20 bg-emerald-50 p-3">
                                    <div class="flex items-start gap-2">
                                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-700" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="text-xs font-medium leading-5 text-emerald-800">
                                            Terms accepted <span x-text="selected.terms_accepted_at"></span>
                                            <template x-if="selected.terms_version">
                                                <span> &middot; Version <span x-text="selected.terms_version"></span></span>
                                            </template>
                                        </span>
                                    </div>
                                    <template x-if="selected.agreement_download_url">
                                        <a :href="selected.agreement_download_url" class="pd-btn-primary mt-3 min-h-11 w-full justify-center gap-2 text-sm" download>
                                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            {{ __('Download Accepted Agreement PDF') }}
                                        </a>
                                    </template>
                                </div>
                            </template>
                            <template x-if="selected.email_update_url">
                                <form :action="selected.email_update_url" method="POST" class="mt-5 border-t border-white/[0.04] pt-4">
                                    @csrf
                                    @method('PATCH')
                                    <label for="application-email-editor" class="text-[0.65rem] uppercase tracking-[0.12em] text-boss-ivory/38">
                                        {{ __('Edit applicant email') }}
                                    </label>
                                    <div class="mt-2 flex flex-col gap-2 sm:flex-row">
                                        <input
                                            id="application-email-editor"
                                            name="email"
                                            type="email"
                                            :value="selected.email"
                                            required
                                            autocomplete="email"
                                            class="pd-input min-h-11 flex-1"
                                        >
                                        <button type="submit" class="pd-btn-secondary h-11 justify-center whitespace-nowrap">
                                            {{ __('Save Email') }}
                                        </button>
                                    </div>
                                    <p class="mt-2 text-[0.68rem] leading-5 text-boss-ivory/38">
                                        {{ __('For approved members, this updates their login email and resends the approval email only if they have not logged in or submitted onboarding yet.') }}
                                    </p>
                                </form>
                            </template>
                        </div>

                        {{-- Message / motivation --}}
                        <template x-if="selected.message">
                            <div class="rounded-xl border border-white/[0.06] bg-white/[0.025] p-5">
                                <p class="mb-3 text-[0.68rem] uppercase tracking-[0.14em] text-boss-ivory/35">Their Message</p>
                                <p class="whitespace-pre-line text-sm leading-relaxed text-boss-ivory/70" x-text="selected.message"></p>
                            </div>
                        </template>

                        {{-- Photos --}}
                        <template x-if="selected.photo_view_urls && selected.photo_view_urls.length > 0">
                            <div>
                                <p class="mb-3 text-[0.68rem] uppercase tracking-[0.14em] text-boss-ivory/35">
                                    Photos (<span x-text="selected.photo_view_urls.length"></span>)
                                </p>
                                <div class="grid grid-cols-2 gap-3">
                                    <template x-for="(url, i) in selected.photo_view_urls" :key="i">
                                        <div class="overflow-hidden rounded-xl border border-white/[0.06] bg-white/[0.025]">
                                            <a :href="url" target="_blank" rel="noopener" class="block">
                                                <img
                                                    :src="url"
                                                    :alt="'Photo ' + (i + 1)"
                                                    class="h-48 w-full object-cover transition hover:opacity-90"
                                                    loading="lazy"
                                                />
                                            </a>
                                            <div class="flex items-center justify-between px-3 py-2">
                                                <span class="text-[0.65rem] text-boss-ivory/35" x-text="'Photo ' + (i + 1)"></span>
                                                <a
                                                    :href="selected.photo_download_urls[i]"
                                                    class="text-[0.65rem] text-boss-gold transition hover:text-boss-gold-light"
                                                    download
                                                >Download</a>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                    </div>

                    {{-- Footer actions --}}
                    <div class="shrink-0 border-t border-white/[0.06] px-6 py-4">
                        <template x-if="selected.status === 'pending'">
                            <div class="flex gap-3">
                                <form :action="selected.approve_url" method="POST" class="flex-1">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="pd-btn-primary w-full"
                                    >
                                        Approve Application
                                    </button>
                                </form>
                                <form :action="selected.reject_url" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="rounded-xl border border-red-400/30 bg-red-400/10 px-4 py-2.5 text-sm font-semibold text-red-300 transition hover:bg-red-400/20"
                                    >
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </template>
                        <template x-if="selected.status !== 'pending'">
                            <div class="space-y-3">
                                <p class="text-center text-sm text-boss-ivory/35">
                                    Application
                                    <span class="capitalize text-boss-ivory/60" x-text="selected.status"></span>
                                    <template x-if="selected.reviewed_by">
                                        <span> &middot; Reviewed by <span class="text-boss-ivory/50" x-text="selected.reviewed_by"></span></span>
                                    </template>
                                </p>
                                <template x-if="selected.mark_reward_paid_url">
                                    <form :action="selected.mark_reward_paid_url" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full rounded-xl border border-boss-gold/25 bg-boss-gold/10 px-4 py-2.5 text-sm font-semibold text-boss-gold transition hover:bg-boss-gold hover:text-boss-ink">
                                            Mark Referral Reward Paid
                                        </button>
                                    </form>
                                </template>
                                <template x-if="selected.resend_approval_url">
                                    <form :action="selected.resend_approval_url" method="POST" class="rounded-xl border border-green-300/15 bg-green-400/[0.06] p-3">
                                        @csrf
                                        <button type="submit" class="w-full rounded-xl border border-green-300/20 bg-green-400/10 px-4 py-2.5 text-sm font-semibold text-green-200 transition hover:bg-green-400/20">
                                            Resend Approval Email
                                        </button>
                                        <p class="mt-2 text-center text-[0.68rem] leading-relaxed text-green-100/45">
                                            Sends the login and Model Information Form email again with a fresh temporary password.
                                        </p>
                                    </form>
                                </template>
                                <template x-if="selected.delete_url">
                                    <form
                                        :action="selected.delete_url"
                                        method="POST"
                                        @submit.prevent="openApplicationDeleteDialog($event)"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full rounded-xl border border-red-400/25 bg-red-400/10 px-4 py-2.5 text-sm font-semibold text-red-300 transition hover:bg-red-400/20">
                                            Delete Application
                                        </button>
                                    </form>
                                </template>
                            </div>
                        </template>
                    </div>

                </div>
            </template>
        </div>

        <div
            x-show="deleteDialog.open"
            x-cloak
            x-transition.opacity.duration.150ms
            class="fixed inset-0 z-[110] flex items-center justify-center bg-black/75 px-4 py-6 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-labelledby="delete-application-dialog-title"
            @click.self="closeApplicationDeleteDialog()"
        >
            <section
                x-show="deleteDialog.open"
                x-transition:enter="transition duration-180 ease-out"
                x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                class="w-full max-w-lg overflow-hidden rounded-2xl border border-[#f0b4c4] bg-[linear-gradient(135deg,#fff9fb,#ffedf3)] text-[#2a141d] shadow-[0_28px_90px_rgba(54,24,36,0.35)]"
            >
                <div class="border-b border-[#f0b4c4]/70 p-5">
                    <p class="text-[0.64rem] font-semibold uppercase tracking-[0.18em] text-[#b42342]">{{ __('Permanent Action') }}</p>
                    <h2 id="delete-application-dialog-title" class="mt-2 font-display text-2xl text-[#2a141d]">{{ __('Delete application?') }}</h2>
                    <p
                        class="mt-2 text-sm leading-6 text-[#60424d]"
                        x-text="deleteDialog.message || '{{ __('This will permanently remove the application, referral link, and uploaded application photos.') }}'"
                    ></p>
                </div>

                <div class="space-y-4 p-5">
                    <div class="rounded-xl border border-[#f0aabd] bg-[#ffe1e9] px-4 py-3">
                        <p class="text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-[#b42342]">{{ __('Application') }}</p>
                        <p class="mt-1 font-semibold text-[#2a141d]" x-text="deleteDialog.name || '{{ __('Selected application') }}'"></p>
                        <p class="mt-0.5 break-all text-xs text-[#6f4e5a]" x-text="deleteDialog.email"></p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            class="pd-btn-secondary h-11 justify-center"
                            :disabled="deleteDialog.submitting"
                            @click="closeApplicationDeleteDialog()"
                        >
                            {{ __('Cancel') }}
                        </button>
                        <button
                            type="button"
                            class="inline-flex h-11 items-center justify-center gap-2 rounded-xl border border-[#b42342] bg-[#d9254f] px-5 text-[0.68rem] font-semibold uppercase tracking-[0.16em] text-white transition hover:border-[#8f1c35] hover:bg-[#b42342] disabled:cursor-wait disabled:opacity-60"
                            :disabled="deleteDialog.submitting"
                            @click="confirmApplicationDelete()"
                        >
                            <svg x-show="deleteDialog.submitting" x-cloak class="h-3.5 w-3.5 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M21 12a9 9 0 0 1-9 9v-3a6 6 0 0 0 6-6h3Z"></path>
                            </svg>
                            <span x-text="deleteDialog.submitting ? '{{ __('Deleting') }}' : '{{ __('Delete application') }}'"></span>
                        </button>
                    </div>
                </div>
            </section>
        </div>

        {{-- Page header --}}
        <header class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="pd-kicker">{{ __('Recruitment') }}</p>
                <h1 class="pd-heading mt-2 text-[clamp(2rem,4vw,2.6rem)]">{{ __('Applications') }}</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('admin.applications.index') }}">
                    <label for="applications-per-page" class="sr-only">{{ __('Rows per page') }}</label>
                    <select id="applications-per-page" name="per_page" class="pd-input h-11 w-auto min-w-28" onchange="this.form.submit()">
                        @foreach ([10, 20, 50] as $size)
                            <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }} {{ __('rows') }}</option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('admin.applications.export') }}" class="pd-btn-secondary h-11 w-fit gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M8 2v8m0 0 3-3m-3 3L5 7"/>
                        <path d="M3 12.5h10"/>
                    </svg>
                    {{ __('Download CRM CSV') }}
                </a>
            </div>
        </header>

        {{-- Flash messages --}}
        @if (session('status'))
            <div class="rounded-xl border border-green-400/20 bg-green-400/10 p-4 text-sm text-green-200">
                {{ session('status') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="space-y-3 rounded-xl border border-amber-300/20 bg-amber-300/10 p-4 text-sm text-amber-100">
                <p>{{ session('warning') }}</p>
                @if (session('approval_fallback_password'))
                    <div class="rounded-xl border border-amber-300/25 bg-boss-ink px-4 py-3 text-boss-ivory">
                        <p class="text-[0.65rem] uppercase tracking-[0.14em] text-amber-200/60">{{ __('Temporary password (email failed)') }}</p>
                        <p class="mt-1 text-xs text-boss-ivory/40">{{ session('approval_fallback_email') }}</p>
                        <p class="mt-2 select-all break-all font-mono text-base font-semibold tracking-wide">{{ session('approval_fallback_password') }}</p>
                    </div>
                @endif
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-400/20 bg-red-400/10 p-4 text-sm text-red-200">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Applications table --}}
        @if ($referralLeads->isNotEmpty())
            <section class="rounded-2xl border border-white/[0.06] bg-boss-panel-strong p-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="pd-kicker">{{ __('Referrals') }}</p>
                        <h2 class="mt-2 font-display text-2xl text-boss-ivory">{{ __('Referral Leads') }}</h2>
                        <p class="mt-2 text-sm text-boss-ivory/42">{{ __('Member-submitted referrals waiting to become applications.') }}</p>
                    </div>
                    <span class="rounded-full border border-boss-gold/15 bg-boss-gold/[0.07] px-3 py-1.5 text-[0.65rem] uppercase tracking-[0.14em] text-boss-gold">
                        {{ number_format($referralLeads->total()) }} {{ __('leads') }}
                    </span>
                </div>

                <div class="mt-5 grid gap-3 lg:grid-cols-2">
                    @foreach ($referralLeads as $lead)
                        <article class="rounded-xl border border-white/[0.06] bg-white/[0.025] p-4">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-boss-ivory">{{ $lead->candidate_name }}</p>
                                    <p class="mt-1 truncate text-xs text-boss-ivory/40">
                                        {{ $lead->candidate_email ?? $lead->candidate_phone ?? $lead->candidate_social_handle }}
                                    </p>
                                    <p class="mt-2 text-[0.68rem] text-boss-ivory/32">
                                        {{ __('Referred by') }} <span class="text-boss-gold-light">{{ $lead->referrer?->name }}</span>
                                    </p>
                                    <div class="mt-3 flex flex-wrap gap-1.5">
                                        <span class="rounded-full bg-boss-gold/10 px-2 py-0.5 text-[0.62rem] text-boss-gold">{{ $lead->statusLabel() }}</span>
                                        <span class="rounded-full bg-white/[0.04] px-2 py-0.5 text-[0.62rem] text-boss-ivory/38">{{ count($lead->photo_paths ?? []) }} {{ __('photos') }}</span>
                                        @if ($lead->candidate_social_handle)
                                            <span class="rounded-full bg-white/[0.04] px-2 py-0.5 text-[0.62rem] text-boss-ivory/38">{{ $lead->candidate_social_handle }}</span>
                                        @endif
                                    </div>
                                </div>

                                @if ($lead->photo_paths)
                                    <div class="flex shrink-0 gap-2">
                                        @foreach (array_slice($lead->photo_paths, 0, 3) as $index => $path)
                                            <a href="{{ route('admin.applications.referrals.photos.view', [$lead, $index]) }}" target="_blank" rel="noopener" class="block h-12 w-12 overflow-hidden rounded-lg border border-white/[0.06] bg-white/[0.03]">
                                                <img src="{{ route('admin.applications.referrals.photos.view', [$lead, $index]) }}" alt="{{ __('Referral photo') }}" class="h-full w-full object-cover">
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            @if ($lead->note)
                                <p class="mt-4 line-clamp-2 text-sm leading-6 text-boss-ivory/50">{{ $lead->note }}</p>
                            @endif

                            <div class="mt-4 flex flex-wrap gap-2">
                                @if ($lead->status !== \App\Models\ModelReferral::STATUS_REJECTED)
                                    @if ($lead->candidate_email)
                                        <form method="POST" action="{{ route('admin.applications.referrals.convert', $lead) }}">
                                            @csrf
                                            <button type="submit" class="pd-btn-primary">{{ __('Convert to Application') }}</button>
                                        </form>
                                    @else
                                        <span class="rounded-xl border border-white/[0.08] bg-white/[0.03] px-3 py-2 text-[0.68rem] text-boss-ivory/38">{{ __('Needs email to convert') }}</span>
                                    @endif
                                    <form method="POST" action="{{ route('admin.applications.referrals.reject', $lead) }}">
                                        @csrf
                                        <button type="submit" class="rounded-xl border border-red-400/25 bg-red-400/10 px-3 py-2 text-[0.68rem] font-semibold text-red-300 transition hover:bg-red-400/20">{{ __('Reject Lead') }}</button>
                                    </form>
                                @else
                                    <span class="rounded-xl border border-red-400/20 bg-red-400/10 px-3 py-2 text-[0.68rem] text-red-300">{{ __('Rejected') }}</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($referralLeads->hasPages())
                    <div class="mt-5 border-t border-white/[0.06] pt-4">{{ $referralLeads->links() }}</div>
                @endif
            </section>
        @endif

        <div class="overflow-hidden rounded-2xl border border-white/[0.06] bg-boss-panel-strong">
            <div class="overflow-x-auto">
                <table class="pd-table min-w-full">
                    <thead>
                        <tr>
                            <th class="text-left">{{ __('Applicant') }}</th>
                            <th class="text-left">{{ __('Status') }}</th>
                            <th class="text-left">{{ __('Submitted') }}</th>
                            <th class="text-right text-boss-ivory/30">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            @php
                                $linkedApplicationUser = $application->user;
                                $deletesLinkedMember = (bool) $linkedApplicationUser?->isModel();
                                $canManageApplicationEmail = ! $linkedApplicationUser || $linkedApplicationUser->isModel();
                                $canDeleteApplication = ! $linkedApplicationUser || $deletesLinkedMember;
                                $deleteWarning = $deletesLinkedMember
                                    ? __('This will permanently remove the linked member account, onboarding profile, uploaded files, course progress, referrals, reviews, messages, email campaign history, and application records.')
                                    : __('This will permanently remove the application, referral link, and uploaded application photos.');
                                $appData = [
                                    'id'                   => $application->id,
                                    'name'                 => $application->name,
                                    'email'                => $application->email,
                                    'linked_member_name'   => $linkedApplicationUser?->name,
                                    'phone'                => $application->phone,
                                    'message'              => $application->message,
                                    'experience_level'     => $application->experience_level,
                                    'social_handle'        => $application->social_handle,
                                    'age_confirmed'        => $application->age_confirmed,
                                    'terms_accepted_at'    => $application->terms_accepted_at?->toDayDateTimeString(),
                                     'terms_version'        => $application->termsVersionLabel(),
                                     'agreement_download_url' => $application->terms_accepted_at
                                         ? route('admin.applications.agreement.download', $application)
                                         : null,
                                    'status'               => $application->status,
                                    'referrer_name'        => $application->referral?->referrer?->name,
                                    'referral_status'      => $application->referral?->status,
                                    'referral_reward_status' => $application->referral?->reward_status,
                                    'referral_reward_label' => $application->referral?->rewardStatusLabel(),
                                    'mark_reward_paid_url' => $application->referral && $application->referral->reward_status === \App\Models\ModelReferral::REWARD_ELIGIBLE
                                        ? route('admin.applications.referrals.reward-paid', $application->referral)
                                        : null,
                                    'photo_view_urls'      => collect($application->photo_paths ?? [])
                                        ->keys()
                                        ->map(fn ($i) => route('admin.applications.photos.view', [$application, $i]))
                                        ->values()
                                        ->all(),
                                    'photo_download_urls'  => collect($application->photo_paths ?? [])
                                        ->keys()
                                        ->map(fn ($i) => route('admin.applications.photos.show', [$application, $i]))
                                        ->values()
                                        ->all(),
                                    'approve_url'          => route('admin.applications.approve', $application),
                                    'reject_url'           => route('admin.applications.reject', $application),
                                    'resend_approval_url'  => $application->canResendApprovalEmail()
                                        ? route('admin.applications.resend-approval-email', $application)
                                        : null,
                                    'email_update_url'     => $canManageApplicationEmail
                                        ? route('admin.applications.email.update', $application)
                                        : null,
                                    'deletes_member'       => $deletesLinkedMember,
                                    'delete_warning'       => $deleteWarning,
                                    'delete_url'           => $canDeleteApplication
                                        ? route('admin.applications.destroy', $application)
                                        : null,
                                    'reviewed_by'          => $application->reviewer?->name,
                                    'reviewed_at'          => $application->reviewed_at?->toFormattedDateString(),
                                    'created_at'           => $application->created_at->toFormattedDateString(),
                                ];
                            @endphp
                            <tr
                                class="group cursor-pointer transition hover:bg-white/[0.025]"
                                @click="selected = {{ Js::from($appData) }}; open = true"
                            >
                                <td class="align-middle">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-boss-gold/20 bg-boss-gold/10 font-display text-[0.72rem] text-boss-gold">
                                            {{ strtoupper(substr($application->name, 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-medium text-boss-ivory">{{ $application->name }}</div>
                                            <div class="text-[0.75rem] text-boss-ivory/38">{{ $application->email }}</div>
                                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                                @if ($application->experience_level)
                                                    <span class="rounded-full bg-white/[0.04] px-2 py-0.5 text-[0.62rem] text-boss-ivory/35">{{ $application->experience_level }}</span>
                                                @endif
                                                @if ($application->social_handle)
                                                    <span class="rounded-full bg-white/[0.04] px-2 py-0.5 text-[0.62rem] text-boss-ivory/35">{{ $application->social_handle }}</span>
                                                @endif
                                                @if ($application->age_confirmed)
                                                    <span class="rounded-full bg-boss-gold/10 px-2 py-0.5 text-[0.62rem] text-boss-gold">18+</span>
                                                @endif
                                                @if ($application->terms_accepted_at)
                                                    <span class="rounded-full bg-green-400/10 px-2 py-0.5 text-[0.62rem] text-green-300">{{ __('Terms accepted') }}</span>
                                                @endif
                                                @if ($application->photo_paths)
                                                    <span class="rounded-full bg-white/[0.04] px-2 py-0.5 text-[0.62rem] text-boss-ivory/35">
                                                        {{ count($application->photo_paths) }} {{ count($application->photo_paths) === 1 ? 'photo' : 'photos' }}
                                                    </span>
                                                @endif
                                                @if ($application->referral)
                                                    <span class="rounded-full bg-boss-gold/10 px-2 py-0.5 text-[0.62rem] text-boss-gold">
                                                        {{ __('Referred by') }} {{ $application->referral->referrer?->name }}
                                                    </span>
                                                    <span class="rounded-full bg-white/[0.04] px-2 py-0.5 text-[0.62rem] text-boss-ivory/35">
                                                        {{ $application->referral->rewardStatusLabel() }}
                                                    </span>
                                                @endif
                                                @if ($application->profile?->isFullyOnboarded())
                                                    <span class="rounded-full bg-green-400/10 px-2 py-0.5 text-[0.62rem] text-green-300">{{ __('Fully Onboarded') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <span class="rounded-full px-2.5 py-1 text-[0.65rem] capitalize {{ $application->status === \App\Models\ModelApplication::STATUS_PENDING ? 'bg-boss-gold/10 text-boss-gold' : ($application->status === \App\Models\ModelApplication::STATUS_APPROVED ? 'bg-green-400/10 text-green-300' : 'bg-red-400/10 text-red-300') }}">
                                        {{ __($application->status) }}
                                    </span>
                                </td>
                                <td class="align-middle text-[0.78rem] text-boss-ivory/42">
                                    {{ $application->created_at->toFormattedDateString() }}
                                </td>
                                <td class="align-middle text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <span class="inline-flex h-10 min-w-[4.75rem] items-center justify-center gap-1 rounded-lg border border-white/[0.07] bg-white/[0.035] px-3 text-[0.72rem] font-semibold text-boss-ivory/50 transition group-hover:border-white/[0.12] group-hover:bg-white/[0.055] group-hover:text-boss-ivory/70">
                                            View
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </span>
                                        @if ($canDeleteApplication)
                                            <form
                                                method="POST"
                                                action="{{ route('admin.applications.destroy', $application) }}"
                                                class="inline-flex"
                                                @click.stop
                                                @submit.prevent.stop="openApplicationDeleteDialog($event, {{ Js::from($appData) }})"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-red-400/35 bg-red-400/20 text-red-300 shadow-[0_8px_22px_rgba(239,68,68,0.13)] transition hover:border-red-400/55 hover:bg-red-400/30 hover:text-red-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300/55"
                                                    title="{{ __('Delete application') }}"
                                                    aria-label="{{ __('Delete application for :name', ['name' => $application->name]) }}"
                                                >
                                                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
                                                        <path d="M3 4h10"/>
                                                        <path d="M6.5 2.5h3L10 4H6l.5-1.5Z"/>
                                                        <path d="M5 6v6m3-6v6m3-6v6"/>
                                                        <path d="M4.25 4.5 4.8 13a1.4 1.4 0 0 0 1.4 1.25h3.6A1.4 1.4 0 0 0 11.2 13l.55-8.5"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @else
                                            <span class="block h-10 w-10" aria-hidden="true"></span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-12 text-center text-boss-ivory/35">{{ __('No applications yet.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="flex flex-col gap-3 px-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-boss-ivory/35">
                @if ($applications->total() > 0)
                    {{ __('Showing') }} {{ $applications->firstItem() }}-{{ $applications->lastItem() }} {{ __('of') }} {{ number_format($applications->total()) }} {{ __('applications') }}
                @else
                    {{ __('No applications') }}
                @endif
            </p>
            @if ($applications->hasPages())
                {{ $applications->links() }}
            @endif
        </div>

    </div>
</x-admin-layout>
