import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'
import { sentryVitePlugin } from '@sentry/vite-plugin'

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
  // SENTRY_* from the environment (CI) or .env files.
  const sentry = loadEnv(mode, process.cwd(), 'SENTRY_')

  return {
    build: {
      // Needed so error reports on the deployed app can be symbolicated against the original source.
      // Only when the Sentry plugin uploads them (CI). "hidden": no sourceMappingURL in the bundles,
      // the maps are deleted after upload anyway.
      sourcemap: sentry.SENTRY_AUTH_TOKEN ? 'hidden' : false,
    },
    plugins: [
      vue(),
      vueDevTools(),
      sentryVitePlugin({
        org: sentry.SENTRY_ORG,
        project: sentry.SENTRY_PROJECT,
        authToken: sentry.SENTRY_AUTH_TOKEN,
        url: sentry.SENTRY_URL,
        // Telemetry goes to sentry.io, not Bugsink: extra network call on every build.
        telemetry: false,
        release: {
          name: sentry.SENTRY_RELEASE || process.env.npm_package_version,
          // Bugsink has no releases API (404): sourcemaps are matched by debug ID only.
          create: false,
          finalize: false,
          setCommits: false,
        },
        // No token outside CI (local/dev builds) -> skip upload instead of failing the build.
        disable: !sentry.SENTRY_AUTH_TOKEN,
        sourcemaps: {
          filesToDeleteAfterUpload: ['./dist/**/*.map'],
        },
      }),
    ],
  }
})
