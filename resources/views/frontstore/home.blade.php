@extends( 'frontstore.layouts.default' )

@section( 'layout.frontstore.body' )
    <div id="page-frontstore">
        <ns-navbar url="https://google.com" displayName="Test"></ns-navbar>
    </div>
@endsection

@section( 'layout.frontstore.footer' )
    @vite('resources/ts/frontstore/index.ts')
@endsection