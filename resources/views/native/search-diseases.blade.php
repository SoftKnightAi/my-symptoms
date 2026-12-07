<native:top-bar title="{{ __('Search Diseases') }}">
    <native:top-bar-action
        id="language-switch"
        label="{{ app()->getLocale() === 'ar' ? __('English') : __('Arabic') }}"
        @tap="toggleLanguage"
    />
</native:top-bar>

<native:column class="w-full h-full bg-theme-background p-4 gap-4">
    <native:row class="w-full items-center gap-2 rounded-2xl border border-theme-primary/20 bg-theme-surface p-2 shadow-sm {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
        <native:outlined-text-input
            ref="disease-search"
            class="flex-1 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}"
            label="{{ __('Search') }}"
            placeholder="{{ __('Name, symptom or category') }}"
            native:model.debounce.300ms="query"
            a11y-label="{{ __('Search diseases') }}"
        />
        @if ($query !== '')
            <native:button
                ref="clear-search"
                label="{{ __('Clear') }}"
                variant="ghost"
                a11y-label="{{ __('Clear disease search') }}"
                @press="clearSearch"
            />
        @endif
    </native:row>

    @if ($error !== '')
        <native:row ref="search-error" class="w-full items-center gap-3 rounded-2xl border border-theme-destructive/20 bg-theme-destructive/10 p-4 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
            <native:icon name="exclamationmark.triangle" :size="20" class="text-theme-destructive" />
            <native:text class="flex-1 text-sm text-theme-destructive {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                {{ __($error) }}
            </native:text>
        </native:row>
    @elseif ($query !== '')
        <native:row class="w-full items-center gap-2 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
            <native:badge
                variant="primary"
                label="{{ count($diseases) === 1 ? __(':count result', ['count' => count($diseases)]) : __(':count results', ['count' => count($diseases)]) }}"
            />
        </native:row>
    @endif

    @if (count($diseases) > 0)
        <native:list ref="disease-results" class="w-full flex-1 rounded-2xl border border-theme-outline bg-theme-surface" plain>
            @foreach ($diseases as $disease)
                <native:list-item
                    native:key="disease-{{ Str::slug($disease['name']) }}"
                    ref="disease-result-{{ Str::slug($disease['name']) }}"
                    class="{{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}"
                    :headline="$disease['name']"
                    :supporting="$disease['description']"
                    :overline="$disease['category']"
                    :leadingMonogram="$disease['monogram']"
                    trailingIcon="chevron.right"
                    @press="openDisease({{ $loop->index }})"
                />
            @endforeach
        </native:list>
    @elseif ($query === '')
        <native:column ref="search-prompt" class="w-full flex-1 items-center justify-center gap-3 rounded-3xl border border-theme-accent/20 bg-theme-accent/10 px-8">
            <native:column class="items-center justify-center rounded-full bg-theme-accent/15 p-4">
                <native:icon name="magnifyingglass" :size="32" class="text-theme-accent" />
            </native:column>
            <native:text class="text-lg font-semibold text-theme-on-surface text-center">
                {{ __('Search the WHO ICD-11 database') }}
            </native:text>
            <native:text class="text-sm text-theme-on-surface-variant text-center">
                {{ __('Enter a disease name or condition.') }}
            </native:text>
        </native:column>
    @else
        <native:column ref="empty-state" class="w-full flex-1 items-center justify-center gap-3 rounded-3xl border border-theme-accent/20 bg-theme-accent/10 px-8">
            <native:column class="items-center justify-center rounded-full bg-theme-accent/15 p-4">
                <native:icon name="magnifyingglass" :size="32" class="text-theme-accent" />
            </native:column>
            <native:text class="text-lg font-semibold text-theme-on-surface text-center">
                {{ __('No diseases found') }}
            </native:text>
            <native:text class="text-sm text-theme-on-surface-variant text-center">
                {{ __('Try a different name or category.') }}
            </native:text>
        </native:column>
    @endif
</native:column>