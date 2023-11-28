const { defineConfig } = require("cypress");

module.exports = defineConfig({
  projectId: "tkfq2r",
  chromeWebSecurity: false,
  retries: 2,
  defaultCommandTimeout: 5000,
  watchForFileChanges: false,
  e2e: {
    setupNodeEvents(on, config) {
      // implement node event listeners here

    },
    baseUrl: 'https://solarflow.test',
    supportFile: 'cypress/support/index.js'
  },
});
