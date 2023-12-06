/// <reference types="cypress" />

declare namespace Cypress {
    interface Chainable<Subject> {
        /**
         * Log in the user with the given attributes, or create a new user and then log them in.
         *
         * @example
         * cy.login()
         * cy.login({ id: 1 })
         */
        login(attributes?: object): Chainable<any>;

        /**
         * Log out the current user.
         *
         * @example
         * cy.logout()
         */
        logout(): Chainable<any>;

        /**
         * Fetch the currently authenticated user.
         *
         * @example
         * cy.currentUser()
         */
        currentUser(): Chainable<any>;

        /**
         * Fetch a CSRF token from the server.
         *
         * @example
         * cy.logout()
         */
        csrfToken(): Chainable<any>;

        /**
         * Fetch a fresh list of URI routes from the server.
         *
         * @example
         * cy.logout()
         */
        refreshRoutes(): Chainable<any>;

        /**
         * Create and persist a new Eloquent record using Laravel model factories.
         *
         * @example
         * cy.create('App\\User');
         * cy.create('App\\User', 2);
         * cy.create('App\\User', 2, { active: false });
         * cy.create({ model: 'App\\User', state: ['guest'], relations: ['profile'], count: 2 }
         */
        create(): Chainable<any>;

        /**
         * Refresh the database state using Laravel's migrate:fresh command.
         *
         * @example
         * cy.refreshDatabase()
         * cy.refreshDatabase({ '--drop-views': true }
         */
        refreshDatabase(options?: object): Chainable<any>;

        /**
         * Run Artisan's db:seed command.
         *
         * @example
         * cy.seed()
         * cy.seed('PlansTableSeeder')
         */
        seed(seederClass?: string): Chainable<any>;

        /**
         * Run an Artisan command.
         *
         * @example
         * cy.artisan()
         */
        artisan(command: string, parameters?: object, options?: object): Chainable<any>;

        /**
         * Execute arbitrary PHP on the server.
         *
         * @example
         * cy.php('2 + 2')
         * cy.php('App\\User::count()')
         */
        php(command: string): Chainable<any>;

        /**
         * Assert if toastr success message
         * exists with correct message
         *
         * @param message
         *
         * @example
         * cy.assertSuccessToast('Added user successfully')
         */
        assertSuccessToast(message: string): Chainable<any>

        /**
         * Assert if toastr info message
         * exists with correct message
         *
         * @param message
         *
         * @example
         * cy.assertInfoToast('Notify the user')
         */
        assertInfoToast(message: string): Chainable<any>

         /**
         * Assert if toastr warming message
         * exists with correct message
         *
         * @param message
         *
         * @example
         * cy.assertInfoToast('Notify the user')
         */
         assertWarningToast(message: string): Chainable<any>

        /**
         * Assert if toastr error message
         * exists with correct message
         *
         * @param message
         *
         * @example
         * cy.assertInfoToast('Notify the user')
         */
        assertErrorToast(message: string): Chainable<any>

        /**
         * Assert if the page redirects to the given path
         * @param path
         */
        assertRedirect(path: string): Chainable<any>

        /**
         * Assert if the page redirects from the given path
         * @param path
         */
        assertRedirectFrom(path: string): Chainable<any>

        /**
         * Assert if the database exists
         * @param table
         * @param column
         * @param data
         */
        assertDatabaseHas(table: string, column: string, data: any): Chainable<any>

        /**
         * Assert if the database missing
         * @param table
         * @param column
         * @param data
         */
        assertDatabaseMissing(table: string, column: string, data: any): Chainable<any>

        /**
         * Shortcut for accessing html "data-cy" attributes
         * @param cyName
         * @param options
         *
         * @example
         * cy.getCy('submit') = cy.get("[data-cy='submit']")
         *
         */
        getByData(cyName: string, options?: Partial<Loggable & Timeoutable & Withinable & Shadow>): Chainable<JQuery<any>>
    }
}
