import { defineConfig } from 'cypress'

// Proteksi: seluruh E2E hanya diperbolehkan pada server lokal.
const baseUrl = process.env.CYPRESS_BASE_URL || 'http://127.0.0.1:8000'
const target = new URL(baseUrl)
if (!['localhost', '127.0.0.1', '::1'].includes(target.hostname)) {
  throw new Error('E2E SMART-ABK dibatasi ke localhost; jangan uji data InfinityFree/production.')
}

export default defineConfig({
  video: false,
  screenshotOnRunFailure: true,
  defaultCommandTimeout: 8000,
  pageLoadTimeout: 30000,
  e2e: {
    baseUrl,
    specPattern: 'cypress/e2e/smart-abk/**/*.cy.js',
    supportFile: 'cypress/support/e2e.js',
    testIsolation: true,
  },
})
