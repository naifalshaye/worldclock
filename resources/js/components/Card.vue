<template>
  <Card class="h-auto" style="max-width: 300px">
    <div class="px-3 py-3">
      <div class="mt-2 text-center">
        <table class="world-clock-table w-full">
          <thead>
            <tr>
              <th>{{ __('City') }}</th>
              <th>{{ __('Time') }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(time, index) in times" :key="index">
              <td class="world-clock-cell">{{ time.name }}</td>
              <td class="world-clock-cell whitespace-nowrap">
                {{ time.time }}
                <span class="world-clock-icon" :title="time.night ? __('Night') : __('Day')">
                  <Icon :name="time.night ? 'moon' : 'sun'" type="mini" class="inline-block" />
                </span>
              </td>
            </tr>
          </tbody>
        </table>

        <p v-if="error" class="mt-2 text-sm text-red-500">{{ error }}</p>
      </div>
    </div>
  </Card>
</template>

<script>
// Nova 5 ships Heroicons (sun / moon) through laravel-nova-ui.
import { Icon } from 'laravel-nova-ui'

// Default and minimum refresh period: every refresh is a request to the server.
const DEFAULT_PERIOD = 1000
const MIN_PERIOD = 1000

// After a failed refresh (server error, no connection) the wait doubles, up to a minute.
const MAX_RETRY_DELAY = 60000

export default {
  components: { Icon },

  props: ['card'],

  data: () => ({
    times: [],
    error: null,
    timer: null,
    stopped: false,
    failures: 0,
  }),

  computed: {
    period() {
      const ms = Number(this.card.ms)

      return Number.isFinite(ms) && ms > 0 ? Math.max(ms, MIN_PERIOD) : DEFAULT_PERIOD
    },

    hasTimezones() {
      const timezones = this.card.timezones

      if (!timezones) {
        return false
      }

      return Array.isArray(timezones) ? timezones.length > 0 : Object.keys(timezones).length > 0
    },
  },

  mounted() {
    this.refresh()
  },

  beforeUnmount() {
    this.stopped = true
    clearTimeout(this.timer)
  },

  methods: {
    refresh() {
      if (this.stopped) {
        return
      }

      if (!this.hasTimezones) {
        this.error = this.__('No timezones configured.')
        return
      }

      // Skip the request while the browser tab is hidden.
      if (document.hidden) {
        this.schedule()
        return
      }

      Nova.request()
        .post('/nova-vendor/world-clock/get_times', {
          timezones: this.card.timezones,
          timeFormat: this.card.timeFormat,
        })
        .then(({ data }) => {
          this.times = data
          this.error = null
          this.failures = 0
        })
        .catch(error => {
          const response = error && error.response
          const status = response ? response.status : 0

          this.error =
            (response && response.data && response.data.message) ||
            this.__('Unable to load the world clock.')

          // Invalid configuration or no access (4xx): retrying would fail the same way.
          // Timeouts and rate limits (408, 429) are retried like server errors.
          if (status >= 400 && status < 500 && status !== 408 && status !== 429) {
            this.stopped = true
          } else {
            this.failures++
          }
        })
        .finally(() => this.schedule())
    },

    // Chained timeouts (not setInterval) so requests never overlap.
    schedule() {
      if (this.stopped) {
        return
      }

      clearTimeout(this.timer)
      this.timer = setTimeout(this.refresh, this.delay())
    },

    // The period, doubled for each failed refresh in a row, up to a minute (or the period if it is longer).
    delay() {
      return Math.max(this.period, Math.min(this.period * 2 ** this.failures, MAX_RETRY_DELAY))
    },
  },
}
</script>

<style scoped>
.world-clock-table th {
  padding-bottom: 0.25rem;
}

.world-clock-cell {
  height: 35px;
}

.world-clock-icon {
  color: #f7941d;
}
</style>
