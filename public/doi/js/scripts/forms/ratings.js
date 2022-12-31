// {{-- CS Icon implementation --}}

  $('#ratingCSIconInteractive').barrating();
  $('#ratingCSIconReadonly').barrating({
    initialRating: $('#ratingCSIconReadonly').data('initialRating'),
    readonly: $('#ratingCSIconReadonly').data('readonly'),
    showValues: $('#ratingCSIconReadonly').data('showValues'),
    showSelectedRating: $('#ratingCSIconReadonly').data('showSelectedRating'),
  });

// {{-- CSS icons --}}
  $('#ratingCSSIconInteractive').barrating();
  $('#ratingCSSIconReadonly').barrating({
    initialRating: $('#ratingCSSIconReadonly').data('initialRating'),
    readonly: $('#ratingCSSIconReadonly').data('readonly'),
    showValues: $('#ratingCSSIconReadonly').data('showValues'),
    showSelectedRating: $('#ratingCSSIconReadonly').data('showSelectedRating'),
  });

// {{-- Ten points --}}

 $('#ratingTenPointsInteractive').barrating();

  $('#ratingTenPointsReadonly').barrating({
    initialRating: $('#ratingTenPointsReadonly').data('initialRating'),
    readonly: $('#ratingTenPointsReadonly').data('readonly'),
    showValues: $('#ratingTenPointsReadonly').data('showValues'),
    showSelectedRating: $('#ratingTenPointsReadonly').data('showSelectedRating'),
  });

// {{-- // Low bars --}}
  $('#barsLowInteractive').barrating({initialRating: -1});

  $('#barsLowReadonly').barrating({
    initialRating: $('#barsLowReadonly').data('initialRating'),
    readonly: $('#barsLowReadonly').data('readonly'),
    showValues: $('#barsLowReadonly').data('showValues'),
    showSelectedRating: $('#barsLowReadonly').data('showSelectedRating'),
  });
  
// {{-- Tall bars --}}

  $('#barsTallInteractive').barrating({initialRating: -1});

  $('#barsTallReadonly').barrating({
    initialRating: $('#barsTallReadonly').data('initialRating'),
    readonly: $('#barsTallReadonly').data('readonly'),
    showValues: $('#barsTallReadonly').data('showValues'),
    showSelectedRating: $('#barsTallReadonly').data('showSelectedRating'),
  });
  
// {{-- Buttons --}}

  $('#ratingButtonInteractive').barrating({
    initialRating: $('#ratingButtonInteractive').data('initialRating'),
    readonly: $('#ratingButtonInteractive').data('readonly'),
    showValues: $('#ratingButtonInteractive').data('showValues'),
    showSelectedRating: $('#ratingButtonInteractive').data('showSelectedRating'),
  });

  $('#ratingButtonReadonly').barrating({
    initialRating: $('#ratingButtonReadonly').data('initialRating'),
    readonly: $('#ratingButtonReadonly').data('readonly'),
    showValues: $('#ratingButtonReadonly').data('showValues'),
    showSelectedRating: $('#ratingButtonReadonly').data('showSelectedRating'),
  });
  
  //Top label input rating
  $('#ratingTopLabel').barrating();
  // Floating label input rating
  $('#ratingFloatingLabel').barrating();
  // Filled input rating
  $('#ratingFilled').barrating();
  
