/**
 * will bootstrap time
 */
import '../shared/time';

console.log( 'Frontstore is loading...' );

import * as baseComponents from './components/components';

import { createApp } from 'vue/dist/vue.esm-bundler';

const posApp    =   createApp({
    mounted() {
        // ...
    },
});

for( let name in baseComponents ) {
    posApp.component( name, baseComponents[ name ] );
}

posApp.mount( '#page-frontstore' );

( window as any ).posApp =   posApp;