(function () {
  window.addEventListener('DOMContentLoaded', (event) => {

    document.getElementById('start-walk').addEventListener('click', () => {

    const wt = new Walkthrough();

    let steps = [];

    steps.push({
        title: 'Shepherd.js:',
        desc: 'Shepherds styles are kept minimal, allowing you to easily customize the look and feel, but still give you enough to drop in and be ready to go quickly.',
        selector: '#basic-tour',
        fixPadding: true
    });

    steps.push({
        title: 'Driver.js',
        desc: ' Light-weight, no-dependency, vanilla JavaScript engine to drive users focus across the page',
        selector: '#card-tour',
        fixPadding: true
    });

    steps.push({
        title: 'Walkthrough.js:',
        desc: 'A javascript library for easy walkthrough and site tour',
        selector: '#walkthrough',
        fixPadding: true
    });


    wt.setTutorial(steps).subscribe(
        () => {
            console.log('Walkthrough Done!');
        }
    );
    }, false);
  });
})();