<?php

namespace App\Services;

use App\Models\AIGeneration;
use App\Models\Image;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image as InterventionImage;

class AIImageService
{
    public function generateImage(string $prompt, array $options = []): AIGeneration
    {
        $userId = Auth::id();
        if (!$userId) {
            throw new \Exception('User must be authenticated to generate images');
        }

        $user = Auth::user();
        
        // Determine provider and model
        $provider = $user->ai_provider ?? 'demo';
        $model = $user->ai_model ?? 'demo-model';

        $generation = AIGeneration::create([
            'user_id' => $userId,
            'provider' => $provider,
            'model_name' => $model,
            'prompt' => $prompt,
            'parameters' => $options,
            'status' => 'processing'
        ]);

        try {
            // Check if user has configured their own AI settings
            if ($user->ai_provider && $user->ai_api_key) {
                $image = $this->generateWithUserSettings($user, $prompt, $options);
            }
            // Fallback to global environment settings
            elseif (env('HUGGINGFACE_API_KEY') || env('REPLICATE_API_TOKEN') || env('OPENAI_API_KEY')) {
                $image = $this->generateRealAIImage($prompt, $options);
            } else {
                // Fallback to placeholder for demo purposes
                $image = $this->createPlaceholderImage($prompt);
            }

            $filename = 'ai_' . Str::uuid() . '.jpg';
            $path = "images/{$filename}";

            // Ensure directories exist with proper error handling
            try {
                if (!Storage::exists('public/images')) {
                    Storage::makeDirectory('public/images');
                }
                if (!Storage::exists('public/thumbnails')) {
                    Storage::makeDirectory('public/thumbnails');
                }
            } catch (\Exception $e) {
                Log::warning('Failed to create storage directories', ['error' => $e->getMessage()]);
            }
            
            // Ensure public directories exist for all environments with proper error handling
            try {
                if (!file_exists(public_path('images'))) {
                    if (!mkdir(public_path('images'), 0775, true) && !is_dir(public_path('images'))) {
                        throw new \Exception('Failed to create images directory');
                    }
                }
                if (!file_exists(public_path('thumbnails'))) {
                    if (!mkdir(public_path('thumbnails'), 0775, true) && !is_dir(public_path('thumbnails'))) {
                        throw new \Exception('Failed to create thumbnails directory');
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Failed to create public directories', ['error' => $e->getMessage()]);
            }

            // Save the main image to storage
            Storage::put('public/' . $path, $image);
            Log::info('Saved main image to storage', ['path' => 'public/' . $path]);

            // Try to save to public directory for direct access (needed for production)
            try {
                $publicImagePath = public_path('images' . DIRECTORY_SEPARATOR . $filename);
                if (file_put_contents($publicImagePath, $image) === false) {
                    throw new \Exception('Failed to write image file');
                }
                Log::info('Saved main image to public directory', ['path' => $publicImagePath]);
            } catch (\Exception $e) {
                Log::warning('Failed to save image to public directory', ['error' => $e->getMessage(), 'path' => public_path('images')]);
                // Continue execution - we still have the storage version
            }

            // Create intervention image from the raw data
            $intervention = InterventionImage::make($image);
            $thumbnail = clone $intervention;
            $thumbnail->fit(300, 300);
            
            // Save thumbnail to storage
            $thumbnailData = $thumbnail->encode('jpg', 85);
            Storage::put('public/thumbnails/' . $filename, $thumbnailData);
            Log::info('Saved thumbnail to storage', ['path' => 'public/thumbnails/' . $filename]);

            // Try to save thumbnail to public directory for direct access (needed for production)
            try {
                $publicThumbnailPath = public_path('thumbnails' . DIRECTORY_SEPARATOR . $filename);
                if (!$thumbnail->save($publicThumbnailPath)) {
                    throw new \Exception('Failed to save thumbnail file');
                }
                Log::info('Saved thumbnail to public directory', ['path' => $publicThumbnailPath]);
            } catch (\Exception $e) {
                Log::warning('Failed to save thumbnail to public directory', ['error' => $e->getMessage(), 'path' => public_path('thumbnails')]);
                // Continue execution - we still have the storage version
            }

            // Get file size safely
            $imageSize = 0;
            try {
                $imageSize = Storage::size('public/' . $path);
            } catch (\Exception $e) {
                Log::warning('Could not determine image size', ['path' => 'public/' . $path, 'error' => $e->getMessage()]);
                $imageSize = strlen($image); // Use raw data size as fallback
            }

            $imageRecord = Image::create([
                'filename' => $filename,
                'title' => 'AI Generated: ' . Str::limit($prompt, 50),
                'caption' => "Generated from prompt: {$prompt}",
                'mime_type' => 'image/jpeg',
                'width' => $intervention->width(),
                'height' => $intervention->height(),
                'size_bytes' => $imageSize,
                'user_id' => $userId,
                'privacy_level' => 'public'
            ]);
            
            Log::info('Created image record', ['id' => $imageRecord->id, 'filename' => $filename]);

            $generation->update([
                'image_id' => $imageRecord->id,
                'status' => 'completed'
            ]);
        } catch (\Exception $e) {
            $generation->update([
                'status' => 'failed',
                'error_message' => $e->getMessage()
            ]);
        }

        return $generation->refresh();
    }

    /**
     * Generate image using user's personal AI settings
     */
    private function generateWithUserSettings($user, string $prompt, array $options = []): string
    {
        return match($user->ai_provider) {
            'huggingface' => $this->generateWithHuggingFaceUser($user, $prompt, $options),
            'openai' => $this->generateWithOpenAIUser($user, $prompt, $options),
            'replicate' => $this->generateWithReplicateUser($user, $prompt, $options),
            default => $this->createPlaceholderImage($prompt),
        };
    }

    private function createPlaceholderImage(string $prompt): string
    {
        try {
            $image = InterventionImage::canvas(512, 512, '#667eea');
            
            // Create a nice gradient background
            $image->fill('#f093fb');
            
            // Add some visual elements
            $image->circle(200, 150, 150, function ($draw) {
                $draw->background('#ffffff');
                $draw->border(3, '#667eea');
            });
            
            $image->circle(100, 350, 400, function ($draw) {
                $draw->background('#ffffff');
                $draw->border(3, '#f093fb');
            });

            // Add text without requiring external fonts
            $words = explode(' ', $prompt);
            $lines = array_chunk($words, 3);
            $y = 200;
            foreach (array_slice($lines, 0, 4) as $line) {
                $text = implode(' ', $line);
                if (strlen($text) > 25) {
                    $text = substr($text, 0, 22) . '...';
                }
                $image->text($text, 256, $y, function($font) {
                    $font->size(20);
                    $font->color('#333333');
                    $font->align('center');
                    $font->valign('middle');
                });
                $y += 35;
            }
            
            // Add "AI Generated" watermark
            $image->text('✨ AI Generated Demo', 256, 450, function($font) {
                $font->size(16);
                $font->color('#666666');
                $font->align('center');
            });

            return $image->encode('jpg', 85);
        } catch (\Exception $e) {
            // If image creation fails, create a simple colored rectangle
            $fallbackImage = InterventionImage::canvas(512, 512, '#667eea');
            $fallbackImage->text('AI Generated Image\n(Demo)', 256, 256, function($font) {
                $font->size(24);
                $font->color('#ffffff');
                $font->align('center');
                $font->valign('middle');
            });
            return $fallbackImage->encode('jpg', 85);
        }
    }

    private function generateRealAIImage(string $prompt, array $options = []): string
    {
        // Hugging Face Inference API integration
        if (env('HUGGINGFACE_API_KEY')) {
            return $this->generateWithHuggingFace($prompt, $options);
        }
        
        // Replicate API integration
        if (env('REPLICATE_API_TOKEN')) {
            return $this->generateWithReplicate($prompt, $options);
        }
        
        // OpenAI DALL-E integration
        if (env('OPENAI_API_KEY')) {
            return $this->generateWithOpenAI($prompt, $options);
        }
        
        // Fallback to placeholder
        return $this->createPlaceholderImage($prompt);
    }

    private function generateWithHuggingFace(string $prompt, array $options = []): string
    {
        $apiKey = env('HUGGINGFACE_API_KEY');
        $model = env('HUGGINGFACE_MODEL', 'black-forest-labs/FLUX.1-dev');
        
        if (!$apiKey) {
            throw new \Exception('Hugging Face API key not configured');
        }
        
        // Enhance prompt with style if specified
        $enhancedPrompt = $this->enhancePromptWithStyle($prompt, $options);
        
        try {
            Log::info('Attempting Hugging Face API call', ['model' => $model, 'prompt' => $enhancedPrompt]);
            
            // Parse size options
            $size = $options['size'] ?? '512x512';
            [$width, $height] = explode('x', $size);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post("https://api-inference.huggingface.co/models/{$model}", [
                'inputs' => $enhancedPrompt,
                'parameters' => [
                    'num_inference_steps' => 20,
                    'guidance_scale' => 7.5,
                    'width' => (int)$width,
                    'height' => (int)$height,
                ]
            ]);
            
            Log::info('Hugging Face API response', ['status' => $response->status(), 'length' => strlen($response->body())]);
            
            if ($response->successful()) {
                $imageData = $response->body();
                
                // Validate that we received image data
                if (strlen($imageData) < 1000) {
                    // If response is too small, it might be an error message
                    $errorData = json_decode($imageData, true);
                    if (isset($errorData['error'])) {
                        Log::error('Hugging Face API Error', ['error' => $errorData['error']]);
                        throw new \Exception('Hugging Face API Error: ' . $errorData['error']);
                    }
                    Log::error('Invalid image data size', ['size' => strlen($imageData)]);
                    throw new \Exception('Invalid image data received from Hugging Face (size: ' . strlen($imageData) . ' bytes)');
                }
                
                Log::info('Successfully received image from Hugging Face', ['size' => strlen($imageData)]);
                return $imageData;
            } else {
                $errorData = $response->json();
                $errorMessage = $errorData['error'] ?? 'Unknown error from Hugging Face API';
                Log::error('Hugging Face API HTTP Error', ['status' => $response->status(), 'error' => $errorMessage]);
                throw new \Exception('Hugging Face API Error (' . $response->status() . '): ' . $errorMessage);
            }
            
        } catch (\Exception $e) {
            // Log the error
            Log::error('Hugging Face API failed: ' . $e->getMessage());
            
            // Create an enhanced placeholder with error info
            return $this->createPlaceholderImage($prompt . ' [API Error: ' . $e->getMessage() . ']');
        }
    }

    /**
     * Enhance the prompt with style modifiers
     */
    private function enhancePromptWithStyle(string $prompt, array $options = []): string
    {
        $style = $options['style'] ?? '';
        
        if (empty($style)) {
            return $prompt;
        }
        
        $styleModifiers = [
            'photorealistic' => 'photorealistic, high resolution, ultra detailed, professional photography',
            'digital_art' => 'digital art, concept art, artstation trending, highly detailed',
            'oil_painting' => 'oil painting, classical art style, painted by master artist',
            'watercolor' => 'watercolor painting, soft brush strokes, artistic',
            'anime' => 'anime style, manga art, japanese animation style',
            'cyberpunk' => 'cyberpunk style, neon lights, futuristic, dark atmosphere, sci-fi',
            'fantasy' => 'fantasy art, magical, mythical, epic fantasy style'
        ];
        
        $modifier = $styleModifiers[$style] ?? '';
        
        if (!empty($modifier)) {
            return $prompt . ', ' . $modifier;
        }
        
        return $prompt;
    }

    private function generateWithReplicate(string $prompt, array $options = []): string
    {
        // TODO: Implement Replicate API call
        // For now, return placeholder
        return $this->createPlaceholderImage($prompt);
    }

    private function generateWithOpenAI(string $prompt, array $options = []): string
    {
        // TODO: Implement OpenAI DALL-E API call
        // For now, return placeholder
        return $this->createPlaceholderImage($prompt);
    }

    /**
     * Generate image using user's Hugging Face settings
     */
    private function generateWithHuggingFaceUser($user, string $prompt, array $options = []): string
    {
        $apiKey = $user->ai_api_key;
        $model = $user->ai_model ?: 'black-forest-labs/FLUX.1-dev';
        
        if (!$apiKey) {
            throw new \Exception('Hugging Face API key not configured');
        }
        
        // Enhance prompt with style if specified
        $enhancedPrompt = $this->enhancePromptWithStyle($prompt, $options);
        
        try {
            Log::info('Attempting user Hugging Face API call', ['model' => $model, 'prompt' => $enhancedPrompt]);
            
            // Parse size options
            $size = $options['size'] ?? '512x512';
            [$width, $height] = explode('x', $size);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(60)->post("https://api-inference.huggingface.co/models/{$model}", [
                'inputs' => $enhancedPrompt,
                'parameters' => [
                    'num_inference_steps' => 20,
                    'guidance_scale' => 7.5,
                    'width' => (int)$width,
                    'height' => (int)$height,
                ]
            ]);
            
            Log::info('User Hugging Face API response', ['status' => $response->status(), 'length' => strlen($response->body())]);
            
            if ($response->successful()) {
                $imageData = $response->body();
                
                // Validate that we received image data
                if (strlen($imageData) < 1000) {
                    $errorData = json_decode($imageData, true);
                    if (isset($errorData['error'])) {
                        Log::error('User Hugging Face API Error', ['error' => $errorData['error']]);
                        throw new \Exception('Hugging Face API Error: ' . $errorData['error']);
                    }
                    throw new \Exception('Invalid image data received from Hugging Face');
                }
                
                Log::info('Successfully received image from user Hugging Face', ['size' => strlen($imageData)]);
                return $imageData;
            } else {
                $errorData = $response->json();
                $errorMessage = $errorData['error'] ?? 'Unknown error from Hugging Face API';
                throw new \Exception('Hugging Face API Error (' . $response->status() . '): ' . $errorMessage);
            }
            
        } catch (\Exception $e) {
            Log::error('User Hugging Face API failed: ' . $e->getMessage());
            return $this->createPlaceholderImage($prompt . ' [API Error: ' . $e->getMessage() . ']');
        }
    }

    /**
     * Generate image using user's OpenAI settings
     */
    private function generateWithOpenAIUser($user, string $prompt, array $options = []): string
    {
        // TODO: Implement OpenAI DALL-E API call with user settings
        return $this->createPlaceholderImage($prompt . ' [OpenAI integration coming soon]');
    }

    /**
     * Generate image using user's Replicate settings
     */
    private function generateWithReplicateUser($user, string $prompt, array $options = []): string
    {
        // TODO: Implement Replicate API call with user settings
        return $this->createPlaceholderImage($prompt . ' [Replicate integration coming soon]');
    }
}
