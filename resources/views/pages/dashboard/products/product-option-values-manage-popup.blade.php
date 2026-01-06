<script>
    document.addEventListener( 'DOMContentLoaded', () => {
        nsEvent.subject().subscribe( event => {
            if ( event.identifier === 'ns-table-row-action' && event.value.action.identifier === 'ns.products-option-values-manage' ) {
                var optionId = event.value.row.id;
                let url = "{{ route('api.products.options.values.get', ['option' => '__option_id__']) }}";
                url = url.replace( '__option_id__', optionId );
                Popup.show( nsProductOptionValuesPopup, { productOption: event.value.row, optionValueUrl: url });
            }
        });
    });
</script>