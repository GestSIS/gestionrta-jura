import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'
import { sentryVitePlugin } from '@sentry/vite-plugin'

// https://vite.dev/config/
export default defineConfig({
  build: {
    // Needed so error reports on the deployed app can be symbolicated against the original source.
    sourcemap: true,
  },
  plugins: [
    vue(),
    vueDevTools(),
    sentryVitePlugin({
      org: process.env.SENTRY_ORG,
      project: process.env.SENTRY_PROJECT,
      authToken: process.env.SENTRY_AUTH_TOKEN,
      url: process.env.SENTRY_URL,
      // Telemetry goes to sentry.io, not Bugsink: extra network call on every build.
      telemetry: false,
      release: {
        name: process.env.SENTRY_RELEASE || process.env.npm_package_version,
        // Bugsink has no releases API (404): sourcemaps are matched by debug ID only.
        create: false,
        finalize: false,
      },
      // No token outside CI (local/dev builds) -> skip upload instead of failing the build.
      disable: !process.env.SENTRY_AUTH_TOKEN,
      sourcemaps: {
        filesToDeleteAfterUpload: ['./dist/**/*.map'],
      },
    }),
  ],
})
