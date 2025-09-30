( function( api ) {

	// Extends our custom "movie-review-blog" section.
	api.sectionConstructor['movie-review-blog'] = api.Section.extend( {

		// No events for this type of section.
		attachEvents: function () {},

		// Always make the section active.
		isContextuallyActive: function () {
			return true;
		}
	} );

} )( wp.customize );