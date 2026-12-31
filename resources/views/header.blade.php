@php
    $results = app(\App\Services\ClientSearchSession::class)->all();
@endphp

<header class="topbar">
    <button class="collapse-btn-outside" id="toggleSidebarOutside">◀</button>

    <div class="expedientes-wrapper" id="expWrapper">
        <button class="exp-arrow left" onclick="scrollTabs(-200)">
            <i data-lucide="chevron-left"></i>
        </button>

        <div id="expedientesGlobal" class="expedientes-top">
            <div id="expTabs" class="exp-tabs">

                    @if(session('accounts.searchs'))
                        @foreach($results as $result)
                            <div class="exp-tab">
                                <span class="tab-layout">
                                    <span class="tab-logo" style="color:{{$result->color}}">
                                        @include('accounts.partials.'.$result->folder.'.logo-svg')
                                    </span>
                                    <span class="tab-text">
                                        <a href="{{ url('accounts/'.$result->bucketId.'/'.$result->clientId.'',) }}" class="tab-name">{{$result->clientName}}</a>
                                        <span class="tab-cartera">{{$result->bucketName}}</span>
                                    </span>

                                </span>
                                <span class="close exp-tab-close-button" data-clientid="{{ $result->clientId }}" data-bucketid="{{ $result->bucketId }}">✕</span>
                            </div>
                        @endforeach
                    @endif
            </div>
        </div>

        <button class="exp-arrow right" onclick="scrollTabs(200)">
            <i data-lucide="chevron-right"></i>
        </button>
    </div>

    <details class="button-dropdown-container" name="topbar-menu">
        <summary class="user-dropdown" id="topbar-alerts" data-media-type="banani-button">
            <i data-lucide="user-circle"></i>
            <span>{{ Auth::user()->name }}</span>
            <i data-lucide="chevron-down" class="icon-wrap"></i>
        </summary>

        <div class="button-dropdown-menu button-dropdown-alerts">


            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="button-dropdown-alert-item btn-dropdown-item" onclick="event.preventDefault(); this.closest('form').submit();">
                    Cerrar sesión
                </a>

            </form>

            <a href="{{route('profile.edit')}}" class="button-dropdown-alert-item btn-dropdown-item">
                <span class="nav-text">Modificar perfíl</span>
            </a>

            
        </div>
    </details>    
</header>