
 
  let editor;
  ClassicEditor
    .create( document.querySelector( '#ckeditor' ), {
      //plugins: [ Mention ],
      licenseKey: '',
      mention: {
        feeds: [
          {
            marker: '@',
            feed: getFeedItems,
            itemRenderer: customItemRenderer,
            minimumCharacters: 1
          }
        ]
      },
      toolbar: {
        items: [
          'bold', 'italic', 
          'bulletedList', 'numberedList', '|',
          'outdent', 'indent', '|',
          'uploadImage', 'link', 'blockQuote', 'insertTable','|',
          'undo', 'redo'
        ],
        shouldNotGroupWhenFull: true
      }
    })
    .then( editor => {
      window.editor = editor;
    })
    .catch( error => {
      console.error( 'Oops, something went wrong!' );
      console.error( 'Please, report the following error on https://github.com/ckeditor/ckeditor5/issues with the build id and the error stack trace:' );
      console.warn( 'Build id: 4uycxhagkjct-ur89byu1k71a' );
      console.error( error );
    });

  // Names that can be search
  const items = [
    { id: '@swarley', userId: '1', name: 'Barney Stinson', link: 'https://www.imdb.com/title/tt0460649/characters/nm0000439' },
    { id: '@elyon', userId: '2', name: 'Elyon Cypher Dela Cruz', link: 'https://www.imdb.com/title/tt0460649/characters/nm0004989' },
    { id: '@marry', userId: '3', name: 'Marry Ann Lewis', link: 'https://www.imdb.com/title/tt0460649/characters/nm1130627' },
    { id: '@marshmallow', userId: '4', name: 'Marshall Eriksen', link: 'https://www.imdb.com/title/tt0460649/characters/nm0781981' },
    { id: '@rsparkles', userId: '5', name: 'Robin Scherbatsky', link: 'https://www.imdb.com/title/tt0460649/characters/nm1130627' },
    { id: '@tdog', userId: '6', name: 'Ted Mosby', link: 'https://www.imdb.com/title/tt0460649/characters/nm1102140' }
  ];

  function getFeedItems( queryText ) {
    // As an example of an asynchronous action, return a promise
    // that resolves after a 100ms timeout.
    // This can be a server request or any sort of delayed action.
    return new Promise( resolve => {
      setTimeout( () => {
          const itemsToDisplay = items
              // Filter out the full list of all items to only those matching the query text.
              .filter( isItemMatching )
              // Return 10 items max - needed for generic queries when the list may contain hundreds of elements.
              .slice( 0, 10 );

          resolve( itemsToDisplay );
      }, 100 );
    } );

    // Filtering function - it uses the `name` and `username` properties of an item to find a match.
    function isItemMatching( item ) {
      // Make the search case-insensitive.
      const searchString = queryText.toLowerCase();
      //console.log(item);
      // Include an item in the search results if the name or username includes the current user input.
      return (
          item.name.toLowerCase().includes( searchString ) ||
          item.id.toLowerCase().includes( searchString )
      );
    }
  }
  function customItemRenderer( item ) {
    const itemElement = document.createElement( 'span' );

    itemElement.classList.add( 'custom-item' );
    itemElement.id = `mention-list-item-id-${ item.userId }`;
    itemElement.textContent = `${ item.name } `;

    const usernameElement = document.createElement( 'span' );

    usernameElement.classList.add( 'custom-item-username' );
    usernameElement.textContent = item.id;

    itemElement.appendChild( usernameElement );

    return itemElement;
  }