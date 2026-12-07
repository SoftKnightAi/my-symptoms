<native:top-bar title="{{ $disease['name'] ?: __('Disease Details') }}">
    <native:top-bar-action
        id="language-switch"
        label="{{ app()->getLocale() === 'ar' ? __('English') : __('Arabic') }}"
        @tap="toggleLanguage"
    />
</native:top-bar>

<native:column class="w-full h-full bg-theme-background p-4 gap-5">
    @if ($error !== '')
        <native:column ref="details-error" class="w-full flex-1 items-center justify-center rounded-3xl border border-theme-destructive/20 bg-theme-destructive/10 px-8">
            <native:icon name="exclamationmark.triangle" :size="32" class="text-theme-destructive" />
            <native:text class="text-base text-theme-destructive text-center">
                {{ __($error) }}
            </native:text>
        </native:column>
    @else
        <native:column ref="disease-summary" class="w-full rounded-3xl border border-theme-primary/20 bg-theme-surface p-5 gap-4 shadow-sm">
            <native:row class="w-full items-start gap-4 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
                <native:column class="items-center justify-center rounded-2xl bg-theme-primary/10 p-3">
                    <native:icon name="cross.case" :size="24" class="text-theme-primary" />
                </native:column>
                <native:column class="flex-1 gap-2">
                    <native:text class="text-2xl font-bold text-theme-on-surface {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                        {{ $disease['name'] }}
                    </native:text>
                    <native:text class="text-sm text-theme-on-surface-variant {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                        {{ __($disease['classification']) }}
                    </native:text>
                </native:column>
            </native:row>
            @if ($disease['code'] !== '')
                <native:badge variant="accent" label="{{ __('Code :code', ['code' => $disease['code']]) }}" />
            @endif
        </native:column>

        @if ($disease['definition'] !== '')
            <native:column class="w-full gap-2 rounded-2xl border border-theme-accent/20 bg-theme-accent/10 p-4">
                <native:text class="text-base font-semibold text-theme-on-surface {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                    {{ __('About this condition') }}
                </native:text>
                <native:text class="text-sm text-theme-on-surface {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                    {{ $disease['definition'] }}
                </native:text>
            </native:column>
        @endif

        @if (count($disease['terms']) > 0)
            <native:column class="w-full flex-1 gap-3 rounded-2xl border border-theme-outline bg-theme-surface p-4">
                <native:row class="w-full items-center gap-2 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
                    <native:icon name="text.book.closed" :size="20" class="text-theme-primary" />
                    <native:text class="text-lg font-semibold text-theme-on-surface {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                        {{ __('Related diseases') }}
                    </native:text>
                </native:row>
                <native:list class="w-full flex-1" plain>
                    @foreach ($disease['terms'] as $term)
                        @if ($term['entityPath'] !== null)
                            <native:list-item
                                native:key="term-{{ Str::slug($term['entityPath']) }}"
                                ref="related-disease-{{ Str::slug($term['name']) }}"
                                class="{{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}"
                                :headline="$term['name']"
                                trailingIcon="chevron.right"
                                @press="openRelatedDisease({{ $loop->index }})"
                            />
                        @else
                            <native:list-item
                                native:key="term-{{ Str::slug($term['name']) }}-{{ $loop->index }}"
                                class="{{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}"
                                :headline="$term['name']"
                            />
                        @endif
                    @endforeach
                </native:list>
            </native:column>
        @endif
    @endif
</native:column>