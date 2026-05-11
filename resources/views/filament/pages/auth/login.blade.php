<div
    class="fi-simple-page flex min-h-screen items-center justify-center"
    style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 40%, #2563eb 100%);"
>
    <div class="w-full max-w-md px-4 py-8">
        {{-- Institution Card --}}
        <div class="mb-6 overflow-hidden rounded-2xl bg-white shadow-2xl">
            {{-- Top red accent bar --}}
            <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

            {{-- Header with institution branding --}}
            <div class="bg-gradient-to-b from-blue-50 to-white px-6 pb-4 pt-8 text-center">
                {{-- Shield / crest icon --}}
                <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-full bg-gradient-to-br from-blue-700 to-blue-900 shadow-lg ring-4 ring-white">
                    <svg class="h-10 w-10 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                </div>

                <h1 class="text-xl font-bold tracking-tight text-blue-900">
                    Instituto Tecnol&oacute;gico
                </h1>
                <h2 class="text-lg font-semibold text-blue-800">
                    Puerto de Mejillones
                </h2>
                <p class="mt-2 text-sm text-slate-500">
                    Sistema de Gesti&oacute;n de Activos
                </p>

                {{-- Decorative tricolor line --}}
                <div class="mx-auto mt-4 flex w-32 overflow-hidden rounded-full">
                    <div class="h-1 flex-1 bg-red-500"></div>
                    <div class="h-1 flex-1 bg-white"></div>
                    <div class="h-1 flex-1 bg-blue-600"></div>
                </div>
            </div>

            {{-- Login form --}}
            <div class="px-6 pb-8 pt-4">
                <p class="mb-5 text-center text-sm text-slate-500">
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
            <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-blue-200/70">
            &copy; {{ date('Y') }} ITPM &mdash; Todos los derechos reservados
        </p>
    </div>
</div>
