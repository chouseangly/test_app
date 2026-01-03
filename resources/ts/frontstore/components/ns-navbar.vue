<template>
    <div class="flex justify-between items-center flex-shrink-0">
        <span class="hidden md:inline-block px-2">{{ __( 'Howdy, {name}' ).replace( '{name}', displayName ) }}</span>
    </div>
</template>
<script lang="ts">
import { __ } from '~/libraries/lang';

export default {
    methods: {
        __
    },
    components: {
    },
    name: 'ns-navbar',
    data() {
        return {
            svg: '',
        }
    },
    computed: {
        
    },
    props: [ 'url', 'displayName' ]
}
</script>