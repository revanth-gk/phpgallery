<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('AI Image Generation Settings') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Configure your personal AI provider and API key for image generation. Your API key is encrypted and only used for your requests.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.ai.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="ai_provider" :value="__('AI Provider')" />
            <select id="ai_provider" name="ai_provider" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" onchange="updateModelOptions()">
                <option value="">{{ __('Select a provider') }}</option>
                @foreach(App\Models\User::getAIProviders() as $key => $label)
                    <option value="{{ $key }}" {{ old('ai_provider', $user->ai_provider) === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('ai_provider')" />
        </div>

        <div>
            <x-input-label for="ai_model" :value="__('AI Model')" />
            <select id="ai_model" name="ai_model" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                <option value="">{{ __('Select a model') }}</option>
                @if($user->ai_provider)
                    @foreach($user->getAvailableModels() as $key => $label)
                        <option value="{{ $key }}" {{ old('ai_model', $user->ai_model) === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                @endif
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('ai_model')" />
        </div>

        <div>
            <x-input-label for="ai_api_key" :value="__('API Key')" />
            <input id="ai_api_key" name="ai_api_key" type="password" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" value="{{ old('ai_api_key') }}" placeholder="{{ $user->ai_api_key ? 'API Key is set (enter new key to update)' : 'Enter your API key' }}" />
            <x-input-error class="mt-2" :messages="$errors->get('ai_api_key')" />
            
            @if($user->ai_provider)
                <div class="mt-2 text-sm text-gray-600">
                    @switch($user->ai_provider)
                        @case('huggingface')
                            <p>Get your API key from <a href="https://huggingface.co/settings/tokens" target="_blank" class="text-blue-600 underline">Hugging Face Tokens</a></p>
                            @break
                        @case('openai')
                            <p>Get your API key from <a href="https://platform.openai.com/api-keys" target="_blank" class="text-blue-600 underline">OpenAI API Keys</a></p>
                            @break
                        @case('replicate')
                            <p>Get your API key from <a href="https://replicate.com/account/api-tokens" target="_blank" class="text-blue-600 underline">Replicate API Tokens</a></p>
                            @break
                    @endswitch
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save AI Settings') }}</x-primary-button>

            @if (session('ai-updated'))
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('AI settings saved.') }}</p>
            @endif
        </div>
    </form>

    <script>
        // Model options for each provider
        const modelOptions = {
            huggingface: {
                'black-forest-labs/FLUX.1-dev': 'FLUX.1 Dev',
                'stabilityai/stable-diffusion-2-1': 'Stable Diffusion 2.1',
                'runwayml/stable-diffusion-v1-5': 'Stable Diffusion 1.5',
                'CompVis/stable-diffusion-v1-4': 'Stable Diffusion 1.4'
            },
            openai: {
                'dall-e-3': 'DALL-E 3',
                'dall-e-2': 'DALL-E 2'
            },
            replicate: {
                'stability-ai/stable-diffusion': 'Stable Diffusion',
                'stability-ai/sdxl': 'SDXL'
            }
        };

        function updateModelOptions() {
            const providerSelect = document.getElementById('ai_provider');
            const modelSelect = document.getElementById('ai_model');
            const provider = providerSelect.value;
            
            // Clear existing options
            modelSelect.innerHTML = '<option value="">Select a model</option>';
            
            // Add new options based on provider
            if (provider && modelOptions[provider]) {
                Object.entries(modelOptions[provider]).forEach(([value, label]) => {
                    const option = document.createElement('option');
                    option.value = value;
                    option.textContent = label;
                    modelSelect.appendChild(option);
                });
            }
        }
    </script>
</section>