<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight flex items-center">
                    <span class="mr-3">🎨</span>
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Gallery</span>
                </h2>
                <p class="text-gray-600 text-sm mt-1">Discover and share amazing images</p>
            </div>
            
            <!-- Enhanced View Toggle -->
            <div class="flex space-x-1 bg-gray-100 rounded-xl p-1">
                <a href="{{ route('gallery.index', ['view' => 'public'] + request()->query()) }}" 
                   class="px-6 py-2 rounded-lg text-sm font-semibold transition duration-200 flex items-center space-x-2 {{ ($view ?? 'public') === 'public' ? 'bg-white text-blue-600 shadow-md' : 'text-gray-600 hover:text-gray-800' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Explore</span>
                </a>
                @auth
                <a href="{{ route('gallery.index', ['view' => 'mine'] + request()->query()) }}"
                   class="px-6 py-2 rounded-lg text-sm font-semibold transition duration-200 flex items-center space-x-2 {{ ($view ?? 'public') === 'mine' ? 'bg-white text-blue-600 shadow-md' : 'text-gray-600 hover:text-gray-800' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    <span>My Images</span>
                </a>
                @endauth
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Enhanced Search and Filter Section -->
            <div class="glass-effect rounded-2xl p-6 shadow-xl mb-8">
                <form method="GET" action="{{ route('gallery.index') }}">
                    <input type="hidden" name="view" value="{{ $view ?? 'public' }}">
                    <div class="flex flex-col lg:flex-row space-y-4 lg:space-y-0 lg:space-x-4">
                        <div class="flex-1 relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <input type="text" name="search" placeholder="Search amazing images..." value="{{ request('search') }}" 
                                   class="input-modern pl-10 w-full text-gray-700 placeholder-gray-400">
                        </div>
                        @if(($view ?? 'public') === 'mine' && auth()->check())
                        <div class="lg:w-64">
                            <select name="album_id" class="input-modern w-full text-gray-700">
                                <option value="">All Albums</option>
                                @foreach ($albums as $album)
                                    <option value="{{ $album->id }}" {{ request('album_id') == $album->id ? 'selected' : '' }}>
                                        {{ $album->name }} ({{ $album->images_count }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <button type="submit" class="btn-primary flex items-center space-x-2 lg:px-8">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <span>Search</span>
                        </button>
                    </div>
                </form>
            </div>

        @if($images->count())
        <!-- Enhanced Pinterest-style Masonry Grid -->
        <div class="masonry-grid columns-2 md:columns-3 lg:columns-4 xl:columns-5 gap-6">
            @foreach ($images as $galleryImage)
            <div class="masonry-item">
                <div class="card overflow-hidden group">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden">
                        <a href="{{ route('gallery.show', $galleryImage->uuid) }}" class="block">
                            <img src="{{ $galleryImage->thumbnail }}" alt="{{ $galleryImage->title }}" 
                                 class="w-full h-auto object-cover transition duration-500 group-hover:scale-110"/>
                        </a>
                        
                        <!-- Privacy Badge -->
                        @if(($view ?? 'public') === 'mine' && $galleryImage->privacy_level !== 'public')
                            <div class="absolute top-2 right-2">
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $galleryImage->privacy_level === 'private' ? 'bg-red-500 text-white' : 'bg-yellow-500 text-white' }}">
                                    {{ $galleryImage->privacy_display }}
                                </span>
                            </div>
                        @endif
                        
                        <!-- Overlay for quick actions -->
                        @auth
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end">
                            <div class="p-4 w-full flex justify-between items-end">
                                <!-- Quick Like Button -->
                                <form method="POST" action="{{ route('likes.toggle', $galleryImage->uuid) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/30 transition duration-200">
                                        <svg class="w-5 h-5 {{ $galleryImage->isLikedByUser() ? 'text-red-500 fill-current' : 'text-white' }}" fill="{{ $galleryImage->isLikedByUser() ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                        </svg>
                                    </button>
                                </form>
                                
                                <!-- View Button -->
                                <a href="{{ route('gallery.show', $galleryImage->uuid) }}" 
                                   class="px-4 py-2 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white text-xs font-medium rounded-full transition duration-200">
                                    View Details
                                </a>
                            </div>
                        </div>
                        @endauth
                    </div>
                    
                    <!-- Enhanced Card Content -->
                    <div class="p-5">
                        <!-- User Info -->
                        <div class="flex items-center space-x-3 mb-3">
                            <div class="avatar w-8 h-8 text-xs">
                                {{ substr($galleryImage->user?->name ?? 'U', 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-gray-900 truncate">{{ $galleryImage->title }}</h3>
                                <div class="flex items-center space-x-2">
                                    <p class="text-sm text-gray-600 truncate">{{ $galleryImage->user?->name ?? 'Unknown' }}</p>
                                    @if($galleryImage->user?->role === 'admin')
                                        <span class="role-badge role-admin">Admin</span>
                                    @elseif($galleryImage->user?->role === 'editor')
                                        <span class="role-badge role-editor">Editor</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Enhanced Social Stats -->
                        <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                            <div class="flex items-center space-x-4">
                                <span class="flex items-center space-x-1 hover:text-red-500 transition duration-200">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                    </svg>
                                    <span class="font-medium">{{ $galleryImage->likes->count() }}</span>
                                </span>
                                <span class="flex items-center space-x-1 hover:text-blue-500 transition duration-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.003 9.003 0 01-5.477-1.824L2 22l1.824-4.523A8.984 8.984 0 012 12C2 7.582 6.03 4 12 4s10 3.582 10 8z"></path>
                                    </svg>
                                    <span class="font-medium">{{ $galleryImage->comments->count() }}</span>
                                </span>
                            </div>
                            <span class="text-xs bg-gray-100 px-2 py-1 rounded-full">
                                {{ $galleryImage->created_at->diffForHumans() }}
                            </span>
                        </div>
                        
                        <!-- Albums Tags -->
                        @if(($view ?? 'public') === 'mine' && $galleryImage->albums->count() > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach($galleryImage->albums->take(2) as $al)
                                <span class="text-xs bg-gradient-to-r from-blue-100 to-purple-100 text-blue-800 px-3 py-1 rounded-full font-medium">
                                    {{ $al->name }}
                                </span>
                            @endforeach
                            @if($galleryImage->albums->count() > 2)
                                <span class="text-xs text-gray-400 px-2 py-1">+{{ $galleryImage->albums->count() - 2 }} more</span>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Enhanced Pagination -->
        <div class="mt-12 flex justify-center">
            <div class="bg-white rounded-2xl shadow-lg p-2">
                {{ $images->withQueryString()->links() }}
            </div>
        </div>
        @else
            <!-- Enhanced Empty State -->
            <div class="text-center py-20">
                <div class="float-animation inline-block">
                    <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">No images found</h3>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                    @if(($view ?? 'public') === 'mine')
                        Your gallery is waiting for your first masterpiece! Start by uploading some amazing images.
                    @else
                        The community gallery is just getting started. Be among the first to share something amazing!
                    @endif
                </p>
                @if(($view ?? 'public') === 'mine' && auth()->check())
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('gallery.upload') }}" class="btn-primary inline-flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Upload Your First Image</span>
                    </a>
                    <a href="{{ route('ai.create') }}" class="btn-secondary inline-flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                        <span>Generate with AI</span>
                    </a>
                </div>
                @elseif(!auth()->check())
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="btn-primary inline-flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Login to Upload</span>
                    </a>
                    <a href="{{ route('register') }}" class="btn-secondary inline-flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                        <span>Join Community</span>
                    </a>
                </div>
                @endif
            </div>
        @endif
        </div>
    </div>
</x-app-layout>
