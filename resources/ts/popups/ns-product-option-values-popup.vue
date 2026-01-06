<template>
    <div class="ns-box shadow min-h-[40vh] w-[75vw] md:w-[60vw] lg:w-[60vw] xl:w-[40vw] relative">
        <div class="flex-shrink-0 flex p-2 border-b ns-box-header justify-between items-center">
            <h1 class="text-xl font-bold text-fontcolor text-center">{{ __( 'Manage Option Values' ) }}</h1>
            <div>
                <ns-close-button @click="closePopup()"></ns-close-button>
            </div>
        </div>
        <div class="flex-auto overflow-y-auto ns-box-body flex items-center justify-center">
            <div class="p-2 w-full">
                <table class="table ns-table w-full">
                    <thead>
                        <tr>
                            <th width="50" class="p-1 border">{{ __( 'No.' ) }}</th>
                            <th class="p-1 border">{{ __( 'Name' ) }}</th>
                            <th width="150" class="p-1 border">{{ __( 'Position' ) }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
<script>
import { nsHttpClient, nsSnackBar } from '~/bootstrap';
import { __ } from '~/libraries/lang';
export default {
    name: 'ns-product-option-values-popup',
    props: [ 'popup' ],
    data() {
        return {
            productOption: null,
            optionValueUrl: null,
        }
    },
    mounted() {
        /**
         * if the quantity is defined, then probably
         * we're already trying to edit an existing product
         */
        // if ( this.popup.params.quantity ) {
        //     this.finalValue     =   this.popup.params.quantity;
        // }
        if ( this.popup.params.productOption ) {
            this.productOption = this.popup.params.productOption;
        }

        if ( this.popup.params.optionValueUrl ) {
            this.optionValueUrl = this.popup.params.optionValueUrl;
        }

        console.log( this.productOption?.name ?? 'No Option' );
        console.log( this.optionValueUrl );
    },
    unmounted() {

    },
    methods: {
        __,

        closePopup() {
            /**
             * as this runs under a Promise
             * we need to make sure that
             * it resolve false using the "resolve" function
             * provided as "popup.params".
             * Here we resolve "false" as the user has broken the Promise
             */
            // this.popup.params.reject( false );

            /**
             * we can safely close the popup.
             */
            this.popup.close();
        },

        resolve( params ) {
            this.popup.params.resolve( params );
            this.popup.close();
        }
    }
}
</script>