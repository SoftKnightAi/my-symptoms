<native:top-bar title="{{ __('My Symptoms') }}">
    <native:top-bar-action
        id="language-switch"
        label="{{ app()->getLocale() === 'ar' ? __('English') : __('Arabic') }}"
        @tap="toggleLanguage"
    />
</native:top-bar>

<column
    ref="home-screen"
    fill
    center
    class="bg-theme-background px-6 py-8"
>
    <column ref="home-card" class="w-full gap-5 rounded-3xl border border-theme-primary/20 bg-theme-surface p-3 shadow-sm">
        <native:image
            ref="cover-image"
            src="images/cover.jpg"
            alt="{{ __('My Symptoms cover') }}"
            fit="cover"
            class="w-full h-56 rounded-2xl bg-theme-accent/10"
        />

        <row
            ref="search-diseases-link"
            a11y-label="{{ __('Search Diseases') }}"
            a11y-hint="{{ __('Opens the disease search screen') }}"
            class="w-full items-center gap-3 rounded-2xl border border-theme-primary bg-theme-primary px-5 py-[16] shadow-sm {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}"
            @press="openSearch"
        >
            <icon name="magnifyingglass" class="text-theme-on-primary" :size="22" />
            <text class="flex-1 text-base font-semibold text-theme-on-primary {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                {{ __('Search Diseases') }}
            </text>
            <icon name="{{ app()->getLocale() === 'ar' ? 'chevron.left' : 'chevron.right' }}" class="text-theme-on-primary opacity-70" :size="18" />
        </row>
    </column>
</column>
