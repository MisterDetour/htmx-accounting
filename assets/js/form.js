const form = document.querySelector( '.transaction-form' );

const dateInput = form?.querySelector( 'input[name="date"]' );
const displayInput = form.querySelector( 'input[name="amount_display"]' );
const hiddenInput = form.querySelector( 'input[name="amount"]' );

if ( dateInput ) {
	dateInput.addEventListener( 'click', function () {
		if ( typeof this.showPicker === 'function' ) {
			this.showPicker();
		}
	} );
}

// Synchronize the hidden input value with the display input value and format it correctly
const syncHiddenValue = ( rawValue ) => {
	const normalized = String( rawValue || '' ).replace( /[^0-9.-]/g, '' );

	if ( normalized === '' || normalized === '.' || normalized === '-' ) {
		hiddenInput.value = '';
		return '';
	}

	const numericValue = parseFloat( normalized );
	if ( isNaN( numericValue ) ) {
		hiddenInput.value = '';
		return '';
	}

	hiddenInput.value = numericValue.toFixed( 2 );
	return hiddenInput.value;
};

// Format the display input value based on the hidden input value
const formatDisplayValue = () => {
	const hiddenValue = syncHiddenValue( displayInput.value );

	if ( hiddenValue === '' ) {
		displayInput.value = '';
		return;
	}

	displayInput.value = '$' + parseFloat( hiddenValue ).toLocaleString( 'en-US', {
		minimumFractionDigits: 2,
		maximumFractionDigits: 2
	} );
};

// Event listeners for focus and blur on the display input
displayInput.addEventListener( 'focus', function () {
	const hiddenValue = hiddenInput.value;
	displayInput.value = hiddenValue ? parseFloat( hiddenValue ).toFixed( 2 ) : '';
} );

// Event listener for when the display input loses focus (blur)
displayInput.addEventListener( 'blur', function () {
	formatDisplayValue();
} );

// Event listener for form submission to ensure the hidden input is synchronized
form.addEventListener( 'submit', function () {
	syncHiddenValue( displayInput.value );
} );

// Initial formatting of the display input if it already has a value
if ( displayInput.value ) {
	formatDisplayValue();
}
