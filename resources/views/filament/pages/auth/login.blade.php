<div
    class="fi-simple-page"
    style="display: flex; min-height: 100vh; align-items: center; justify-content: center; background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 40%, #2563eb 100%);"
>
    <div style="width: 100%; max-width: 28rem; padding: 2rem 1rem;">
        {{-- Institution Card --}}
        <div style="margin-bottom: 1.5rem; overflow: hidden; border-radius: 1rem; background: #ffffff; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
            {{-- Top red accent bar --}}
            <div style="height: 6px; background: linear-gradient(to right, #dc2626, #ef4444, #dc2626);"></div>

            {{-- Header with institution branding --}}
            <div style="background: linear-gradient(to bottom, #eff6ff, #ffffff); padding: 2rem 1.5rem 1rem; text-align: center;">
                {{-- Shield / crest icon --}}
                <div style="margin: 0 auto 1rem; display: flex; height: 5rem; width: 5rem; align-items: center; justify-content: center; border-radius: 9999px; background: linear-gradient(to bottom right, #1d4ed8, #1e3a8a); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 0 0 4px #ffffff;">
                    <svg style="height: 2.5rem; width: 2.5rem; color: #ffffff;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </div>

                <h1 style="font-size: 1.25rem; font-weight: 700; letter-spacing: -0.025em; color: #1e3a8a;">
                    Instituto Tecnol&oacute;gico
                </h1>
                <h2 style="font-size: 1.125rem; font-weight: 600; color: #1e40af;">
                    Puerto de Mejillones
                </h2>
                <p style="margin-top: 0.5rem; font-size: 0.875rem; color: #64748b;">
                    Sistema de Gesti&oacute;n de Activos
                </p>

                {{-- Decorative tricolor line --}}
                <div style="margin: 1rem auto 0; display: flex; width: 8rem; overflow: hidden; border-radius: 9999px;">
                    <div style="height: 4px; flex: 1; background: #ef4444;"></div>
                    <div style="height: 4px; flex: 1; background: #ffffff;"></div>
                    <div style="height: 4px; flex: 1; background: #2563eb;"></div>
                </div>
            </div>

            {{-- Login form --}}
            <div style="padding: 1rem 1.5rem 2rem;">
                <p style="margin-bottom: 1.25rem; text-align: center; font-size: 0.875rem; color: #64748b;">
                    Ingrese con su usuario y contrase&ntilde;a
                </p>

                <x-filament-panels::form wire:submit="authenticate">
                    {{ $this->form }}

                    <x-filament-panels::form.actions
                        :actions="$this->getCachedFormActions()"
                        :full-width="$this->hasFullWidthFormActions()"
                    />
                </x-filament-panels::form>
            </div>

            {{-- Bottom red accent bar --}}
            <div style="height: 6px; background: linear-gradient(to right, #dc2626, #ef4444, #dc2626);"></div>
        </div>

        {{-- Footer --}}
        <p style="text-align: center; font-size: 0.75rem; color: rgba(191, 219, 254, 0.7);">
            &copy; {{ date('Y') }} ITPM &mdash; Todos los derechos reservados
        </p>
    </div>
</div>
