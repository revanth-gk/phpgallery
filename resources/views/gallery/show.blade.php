<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('gallery.index') }}" class="text-gray-600 hover:text-gray-800 transition duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-gray-900 leading-tight">{{ $image->title }}</h2>
                    <p class="text-gray-600 text-sm">by {{ $image->user?->name ?? 'Unknown' }}</p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                @if($image->user?->role === 'admin')
                    <span class="role-badge role-admin">Admin</span>
                @elseif($image->user?->role === 'editor')
                    <span class="role-badge role-editor">Editor</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="glass-effect rounded-2xl shadow-xl overflow-hidden">
                <!-- Hero Image Section -->
                <div class="relative bg-black">
                    <img src="{{ $image->url }}" alt="{{ $image->title }}" 
                         class="w-full max-h-[70vh] object-contain mx-auto"/>
                    
                    <!-- Image Overlay Info -->
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-6">
                        <div class="text-white">
                            <div class="flex items-center justify-between mb-2">
                                <h1 class="text-3xl font-bold">{{ $image->title }}</h1>
                                <div class="flex items-center space-x-2">
                                    @if($image->privacy_level !== 'public')
                                        <span class="px-3 py-1 rounded-full text-sm font-medium {{ $image->privacy_level === 'private' ? 'bg-red-500 text-white' : 'bg-yellow-500 text-white' }}">
                                            {{ $image->privacy_display }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-4 text-sm">
                                <span class="flex items-center space-x-2">
                                    <div class="avatar w-8 h-8 text-xs">
                                        {{ substr($image->user?->name ?? 'U', 0, 1) }}
                                    </div>
                                    <span>{{ $image->user?->name ?? 'Unknown' }}</span>
                                </span>
                                <span>•</span>
                                <span>{{ $image->created_at->format('M d, Y') }}</span>
                                <span>•</span>
                                <span>{{ $image->width }} × {{ $image->height }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Actions -->
                <div class="p-6 bg-white border-b">
                    @auth
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-4">
                            <!-- Like Button -->
                            <form method="POST" action="{{ route('likes.toggle', $image->uuid) }}" class="inline">
                                @csrf
                                <button type="submit" class="btn-social {{ $image->isLikedByUser() ? 'btn-liked' : 'btn-like' }}">
                                    <svg class="w-5 h-5" fill="{{ $image->isLikedByUser() ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                    <span>{{ $image->likes()->count() }}</span>
                                </button>
                            </form>

                            <!-- Comment Count -->
                            <div class="btn-social btn-comment">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.003 9.003 0 01-5.477-1.824L2 22l1.824-4.523A8.984 8.984 0 012 12C2 7.582 6.03 4 12 4s10 3.582 10 8z"></path>
                                </svg>
                                <span>{{ $image->comments()->count() }}</span>
                            </div>

                            <!-- View Count -->
                            <div class="btn-social btn-view">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                <span>{{ $image->view_count ?? 0 }}</span>
                            </div>
                        </div>

                        <!-- Share Button -->
                        <button onclick="copyToClipboard('{{ url()->current() }}')" class="btn-social btn-share">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                            </svg>
                            <span>Share</span>
                        </button>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <p class="text-gray-600">Please <a href="{{ route('login') }}" class="text-blue-600 hover:underline">log in</a> to interact with this image.</p>
                    </div>
                    @endauth
                </div>

                <!-- Image Details -->
                <div class="p-6 bg-white border-b">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div class="detail-item">
                                <span class="detail-label">Uploaded by</span>
                                <div class="flex items-center space-x-2">
                                    <div class="avatar w-6 h-6 text-xs">
                                        {{ substr($image->user?->name ?? 'U', 0, 1) }}
                                    </div>
                                    <span class="detail-value">{{ $image->user?->name ?? 'Unknown' }}</span>
                                    @if($image->user?->role === 'admin')
                                        <span class="role-badge role-admin">Admin</span>
                                    @elseif($image->user?->role === 'editor')
                                        <span class="role-badge role-editor">Editor</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Albums</span>
                                <div class="detail-value">
                                    @if($image->albums->count())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($image->albums as $al)
                                                <span class="tag">{{ $al->name }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-500">None</span>
                                    @endif
                                </div>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Uploaded on</span>
                                <span class="detail-value">{{ $image->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="detail-item">
                                <span class="detail-label">Dimensions</span>
                                <span class="detail-value">{{ $image->width }} × {{ $image->height }}</span>
                            </div>
                            @can('viewMetadata', $image)
                            <div class="detail-item">
                                <span class="detail-label">File Size</span>
                                <span class="detail-value">{{ number_format($image->size_bytes / 1024, 2) }} KB</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Format</span>
                                <span class="detail-value">{{ strtoupper(str_replace('image/', '', $image->mime_type)) }}</span>
                            </div>
                            @else
                            <div class="detail-item">
                                <span class="detail-label">Metadata</span>
                                <span class="detail-value text-gray-500">Available only to owner</span>
                            </div>
                            @endcan
                        </div>
                    </div>

                    @if(!empty($image->exif_data))
                    @can('viewMetadata', $image)
                    <div class="mt-6 pt-6 border-t">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            EXIF Data
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($image->exif_data as $key => $value)
                                        <tr class="hover:bg-gray-50">
                                            <td class="py-2 pr-4 font-medium text-gray-600 font-mono text-xs">{{ $key }}</td>
                                            <td class="py-2 text-gray-900">{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endcan
                    @endif
                </div>

                <!-- Comments Section -->
                <div class="p-6 bg-white">
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.003 9.003 0 01-5.477-1.824L2 22l1.824-4.523A8.984 8.984 0 012 12C2 7.582 6.03 4 12 4s10 3.582 10 8z"></path>
                        </svg>
                        Comments ({{ $image->comments()->count() }})
                    </h3>
                    
                    @auth
                    <!-- Add Comment Form -->
                    <div class="mb-8">
                        <form method="POST" action="{{ route('comments.store', $image->uuid) }}">
                            @csrf
                            <div class="flex space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="avatar w-10 h-10">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="relative">
                                        <textarea name="content" rows="3" 
                                                  class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 resize-none" 
                                                  placeholder="Share your thoughts about this image..." 
                                                  required></textarea>
                                        <div class="absolute bottom-3 right-3">
                                            <button type="submit" class="btn-primary px-4 py-2 text-sm">
                                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                </svg>
                                                Post
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    @else
                    <div class="mb-8 p-6 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl border border-blue-200 text-center">
                        <div class="flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-700 mb-3">Join the conversation!</p>
                        <a href="{{ route('login') }}" class="btn-primary inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            Log in to comment
                        </a>
                    </div>
                    @endauth
                    
                    <!-- Comments List -->
                    <div class="space-y-4">
                        @forelse($image->comments as $comment)
                        <div class="comment-card" id="comment-{{ $comment->id }}">
                            <div class="flex space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="avatar w-10 h-10">
                                        {{ substr($comment->user->name, 0, 1) }}
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="bg-gray-50 rounded-xl p-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center space-x-2">
                                                <span class="font-semibold text-gray-900">{{ $comment->user->name }}</span>
                                                @if($comment->user->role === 'admin')
                                                    <span class="role-badge role-admin">Admin</span>
                                                @elseif($comment->user->role === 'editor')
                                                    <span class="role-badge role-editor">Editor</span>
                                                @endif
                                                <span class="text-sm text-gray-500">• {{ $comment->created_at->diffForHumans() }}</span>
                                            </div>
                                            @auth
                                            @can('delete', $comment)
                                            <form method="POST" action="{{ route('comments.destroy', $comment) }}" 
                                                  onsubmit="return confirm('Are you sure you want to delete this comment?');" 
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 transition p-1 rounded">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </form>
                                            @endcan
                                            @endauth
                                        </div>
                                        <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <div class="mb-4">
                                <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.003 9.003 0 01-5.477-1.824L2 22l1.824-4.523A8.984 8.984 0 012 12C2 7.582 6.03 4 12 4s10 3.582 10 8z"></path>
                                </svg>
                            </div>
                            <h4 class="text-lg font-medium text-gray-900 mb-2">No comments yet</h4>
                            <p class="text-gray-500">Be the first to share your thoughts about this image!</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                @auth
                <!-- Image Management Actions -->
                <div class="p-6 bg-gray-50 border-t">
                    <h3 class="text-lg font-semibold mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Manage Image
                    </h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <!-- Album Management -->
                        <div class="bg-white rounded-xl p-4 shadow-sm border">
                            <h4 class="font-semibold mb-3 text-gray-800">Album Management</h4>
                            
                            <!-- Current Albums -->
                            @if($image->albums->count())
                            <div class="mb-4">
                                <p class="text-sm text-gray-600 mb-2">Current albums:</p>
                                @foreach($image->albums as $al)
                                    <form method="POST" action="{{ route('albums.images.remove', [$al, $image->uuid]) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-secondary text-xs mr-2 mb-1">
                                            {{ $al->name }}
                                            <svg class="w-3 h-3 ml-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                            @endif
                            
                            <!-- Add to Album -->
                            <form method="POST" action="" onsubmit="return ensureAlbumSelectedAdd('{{ $image->uuid }}');" data-base-url="{{ url('/albums') }}">
                                @csrf
                                <label for="album_select" class="block text-sm font-medium mb-2">Add to album</label>
                                <select id="album_select" name="album_id" class="w-full border border-gray-300 rounded-lg p-2 mb-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Album</option>
                                    @foreach(App\Models\Album::where('user_id', auth()->id())->orderBy('name')->get() as $album)
                                        <option value="{{ $album->id }}">{{ $album->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-primary w-full">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add to Album
                                </button>
                            </form>
                            
                            <div class="mt-3 text-center">
                                <a class="text-blue-600 hover:text-blue-800 text-sm underline" href="{{ route('albums.index') }}">Manage Albums</a>
                            </div>
                        </div>

                        <!-- Edit Image -->
                        <div class="bg-white rounded-xl p-4 shadow-sm border">
                            <h4 class="font-semibold mb-3 text-gray-800">Edit Image</h4>
                            <form method="POST" action="{{ route('gallery.rename', $image->uuid) }}">
                                @csrf
                                <div class="mb-4">
                                    <label for="new_title" class="block text-sm font-medium mb-2">Image Title</label>
                                    <input id="new_title" type="text" name="new_title" value="{{ old('new_title', $image->title) }}" 
                                           required class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium mb-2">Albums</label>
                                    <div class="max-h-32 overflow-y-auto space-y-1">
                                        @foreach(App\Models\Album::where('user_id', auth()->id())->orderBy('name')->get() as $album)
                                            <label class="flex items-center p-2 hover:bg-gray-50 rounded cursor-pointer">
                                                <input type="checkbox" name="album_ids[]" value="{{ $album->id }}" 
                                                       {{ $image->albums->contains('id', $album->id) ? 'checked' : '' }}
                                                       class="mr-2 text-blue-600 focus:ring-blue-500" />
                                                <span class="text-sm">{{ $album->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="privacy_level_edit" class="block text-sm font-medium mb-2">Privacy Setting</label>
                                    <select id="privacy_level_edit" name="privacy_level" 
                                            class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        @foreach(\App\Models\Image::getPrivacyLevels() as $value => $label)
                                            <option value="{{ $value }}" {{ $image->privacy_level === $value ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <button type="submit" class="btn-warning w-full">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Update Image
                                </button>
                            </form>
                        </div>

                        <!-- Danger Zone -->
                        <div class="bg-white rounded-xl p-4 shadow-sm border border-red-200">
                            <h4 class="font-semibold mb-3 text-red-800 flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 15.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                                Danger Zone
                            </h4>
                            <p class="text-sm text-gray-600 mb-4">Once you delete this image, there is no going back. Please be certain.</p>
                            <form method="POST" action="{{ route('gallery.destroy', $image->uuid) }}" 
                                  onsubmit="return confirm('Are you sure you want to delete this image? This action cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger w-full">
                                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Delete Image
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth

            </div>
        </div>
    </div>
    
    <script>
    function ensureAlbumSelectedAdd(imageUuid) {
        const select = document.getElementById('album_select');
        if (!select.value) {
            alert('Please select an album first.');
            return false;
        }
        const form = select.closest('form');
        const base = form.getAttribute('data-base-url');
        form.setAttribute('action', base + '/' + select.value + '/images/' + imageUuid);
        return true;
    }
    
    function copyToClipboard(text) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                showToast('Link copied to clipboard!');
            }).catch(() => {
                fallbackCopyTextToClipboard(text);
            });
        } else {
            fallbackCopyTextToClipboard(text);
        }
    }
    
    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.position = "fixed";
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            showToast('Link copied to clipboard!');
        } catch (err) {
            showToast('Failed to copy link', 'error');
        }
        
        document.body.removeChild(textArea);
    }
    
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white z-50 transition-all duration-300 transform translate-x-full ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        }`;
        toast.textContent = message;
        document.body.appendChild(toast);
        
        setTimeout(() => toast.classList.remove('translate-x-full'), 100);
        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => document.body.removeChild(toast), 300);
        }, 3000);
    }
    </script>
</x-app-layout>
