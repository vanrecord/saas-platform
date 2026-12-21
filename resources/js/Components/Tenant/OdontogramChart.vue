<template>
  <div class="odontogram-section bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 p-5">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-200 dark:border-slate-700">
      <div>
        <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center">
          <svg class="w-4 h-4 mr-2 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          {{ tm('Interactive_Odontogram_Chart') || 'Interactive Odontogram Chart' }}
        </h3>
        <p class="text-xs text-slate-500 mt-0.5">
          Tooth findings recorded on all items of this invoice.
        </p>
      </div>

      <!-- Dentition Filter Buttons -->
      <div class="flex items-center space-x-2">
        <div class="filters">
          <button
            type="button"
            :class="['filter', activeFilter === 'all' ? 'active' : '']"
            @click="activeFilter = 'all'"
          >
            All teeth (32 perm + 20 pri)
          </button>
          <button
            type="button"
            :class="['filter', activeFilter === 'permanent' ? 'active' : '']"
            @click="activeFilter = 'permanent'"
          >
            Permanent only (11–48)
          </button>
          <button
            type="button"
            :class="['filter', activeFilter === 'primary' ? 'active' : '']"
            @click="activeFilter = 'primary'"
          >
            Primary only (51–85)
          </button>
        </div>
      </div>
    </div>

    <!-- Paper Odontogram Sheet (Mirrors Dental.vue .paper-shell exactly) -->
    <div class="paper-shell mt-4">
      <div class="paper">
        <div class="paper-heading">
          ODONTOGRAM / DENTAL CHART EXAMINATION SHEET
          <span v-if="patientName"> &middot; Patient: {{ patientName }}</span>
        </div>

        <div class="chart-scroll">
          <div class="chart-inner">

            <!-- 1. Upper Permanent Arch (18-11 | 21-28) -->
            <div class="arch-caption">MAXILLARY (UPPER) PERMANENT DENTITION</div>
            <div class="arch-row upper-perm">
              <!-- Upper Right Permanent: 18 down to 11 -->
              <div class="arch-side">
                <div
                  v-for="num in permanent.upperRight"
                  :key="num"
                  :class="['tooth-slot', getToothClass(num, 'permanent')]"
                >
                  <div class="tooth" :data-type="'permanent'">
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Midline -->
              <div class="midline" aria-hidden="true"></div>

              <!-- Upper Left Permanent: 21 up to 28 -->
              <div class="arch-side">
                <div
                  v-for="num in permanent.upperLeft"
                  :key="num"
                  :class="['tooth-slot', getToothClass(num, 'permanent')]"
                >
                  <div class="tooth" :data-type="'permanent'">
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                  </div>
                </div>
              </div>
            </div>

            <!-- 2. Upper Primary / Deciduous Arch (55-51 | 61-65) -->
            <div class="arch-caption" style="margin-top: 10px;">DECIDUOUS ARCH</div>
            <div class="arch-row upper-primary">
              <!-- Upper Right Primary: 3 padding slots + 55..51 -->
              <div class="arch-side">
                <div v-for="n in 3" :key="`ur-empty-${n}`" class="tooth-slot empty"></div>
                <div
                  v-for="num in primary.upperRight"
                  :key="num"
                  :class="['tooth-slot primary-tooth', getToothClass(num, 'primary')]"
                >
                  <div class="tooth" :data-type="'primary'">
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Midline -->
              <div class="midline" aria-hidden="true"></div>

              <!-- Upper Left Primary: 61..65 + 3 padding slots -->
              <div class="arch-side">
                <div
                  v-for="num in primary.upperLeft"
                  :key="num"
                  :class="['tooth-slot primary-tooth', getToothClass(num, 'primary')]"
                >
                  <div class="tooth" :data-type="'primary'">
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                  </div>
                </div>
                <div v-for="n in 3" :key="`ul-empty-${n}`" class="tooth-slot empty"></div>
              </div>
            </div>

            <!-- 3. Horizontal Midline Divider with 'R' and 'L' labels -->
            <div class="divider-line">
              <span class="rl-label">R</span>
              <div class="horizontal-rule"></div>
              <div class="divider-midline"></div>
              <div class="horizontal-rule"></div>
              <span class="rl-label">L</span>
            </div>

            <!-- 4. Lower Primary / Deciduous Arch (85-81 | 71-75) -->
            <div class="arch-caption">DECIDUOUS ARCH</div>
            <div class="arch-row lower-primary">
              <!-- Lower Right Primary: 3 padding slots + 85..81 -->
              <div class="arch-side">
                <div v-for="n in 3" :key="`lr-empty-${n}`" class="tooth-slot empty"></div>
                <div
                  v-for="num in primary.lowerRight"
                  :key="num"
                  :class="['tooth-slot primary-tooth', getToothClass(num, 'primary')]"
                >
                  <div class="tooth" :data-type="'primary'">
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Midline -->
              <div class="midline" aria-hidden="true"></div>

              <!-- Lower Left Primary: 71..75 + 3 padding slots -->
              <div class="arch-side">
                <div
                  v-for="num in primary.lowerLeft"
                  :key="num"
                  :class="['tooth-slot primary-tooth', getToothClass(num, 'primary')]"
                >
                  <div class="tooth" :data-type="'primary'">
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                  </div>
                </div>
                <div v-for="n in 3" :key="`ll-empty-${n}`" class="tooth-slot empty"></div>
              </div>
            </div>

            <!-- 5. Lower Permanent Arch (48-41 | 31-38) -->
            <div class="arch-caption" style="margin-top: 10px;">MANDIBULAR (LOWER) PERMANENT DENTITION</div>
            <div class="arch-row lower-perm">
              <!-- Lower Right Permanent: 48 down to 41 -->
              <div class="arch-side">
                <div
                  v-for="num in permanent.lowerRight"
                  :key="num"
                  :class="['tooth-slot', getToothClass(num, 'permanent')]"
                >
                  <div class="tooth" :data-type="'permanent'">
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                  </div>
                </div>
              </div>

              <!-- Midline -->
              <div class="midline" aria-hidden="true"></div>

              <!-- Lower Left Permanent: 31 up to 38 -->
              <div class="arch-side">
                <div
                  v-for="num in permanent.lowerLeft"
                  :key="num"
                  :class="['tooth-slot', getToothClass(num, 'permanent')]"
                >
                  <div class="tooth" :data-type="'permanent'">
                    <svg class="tooth-face" viewBox="0 0 100 100">
                      <polygon
                        v-for="s in surfaces"
                        :key="s"
                        :points="polygons[s]"
                        :style="{ fill: getSurfaceFill(num, s) }"
                        :title="getToothTitle(num, s)"
                      />
                    </svg>
                    <button
                      type="button"
                      class="tooth-number"
                      :style="getWholeToothStyle(num)"
                      :title="getToothTitle(num, 'whole')"
                    >
                      {{ num }}
                    </button>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Color Guide / Legend -->
        <div class="legend">
          <span class="legend-title">Color guide</span>
          <span
            v-for="c in conditionList"
            :key="c.id || c.value"
            class="legend-item"
          >
            <span class="swatch" :style="{ background: c.color }"></span>
            <span>{{ c.label }}</span>
          </span>
        </div>
      </div>
    </div>

    <!-- Below Grid: Findings Summary and List -->
    <div class="below-grid mt-4 grid grid-cols-1 lg:grid-cols-3 gap-4">
      <!-- Recorded Findings List (2 cols) -->
      <div class="info-card lg:col-span-2">
        <div class="flex items-center justify-between mb-2">
          <h4 class="font-bold text-slate-700 dark:text-slate-200 text-sm">
            Recorded Tooth Findings ({{ Object.keys(findings).length }})
          </h4>
        </div>

        <div v-if="Object.keys(findings).length === 0" class="empty-note py-6 text-center text-slate-400 text-xs">
          No tooth findings recorded on this invoice.
        </div>

        <div v-else class="findings-list divide-y divide-slate-100 dark:divide-slate-700 max-h-64 overflow-y-auto">
          <div
            v-for="(f, key) in findings"
            :key="key"
            class="finding-item py-2 flex items-center justify-between text-xs"
          >
            <div class="flex items-center gap-2 flex-wrap">
              <span class="w-3.5 h-3.5 rounded-full flex-shrink-0" :style="{ background: f.color || '#d83c43' }"></span>
              <span class="font-bold text-slate-800 dark:text-slate-100">Tooth {{ f.tooth }}</span>
              <span class="text-slate-500 font-semibold text-[11px]">({{ f.surface }})</span>
              <span class="text-slate-600 dark:text-slate-300 font-medium">&middot; {{ getConditionLabel(f.condition_id, f.condition_code) }}</span>
              <span v-if="f.status" class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                {{ f.status }}
              </span>
              <span v-if="f.assignedItemName" class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                Linked: {{ f.assignedItemName }}
              </span>
              <span v-if="f.note" class="text-slate-400 text-xs italic truncate max-w-[200px]">"{{ f.note }}"</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Stats Card (1 col) -->
      <div class="info-card flex flex-col justify-between">
        <div>
          <h4 class="font-bold text-slate-700 dark:text-slate-200 text-sm">Odontogram Summary</h4>
          <div class="stat-big mt-2 text-3xl font-extrabold text-primary">{{ Object.keys(findings).length }}</div>
          <div class="stat-small text-xs text-slate-500">Active surface markings</div>
        </div>

        <div class="pt-4 border-t border-slate-100 dark:border-slate-700 mt-4">
          <div class="text-xs font-semibold text-slate-500">Affected Teeth:</div>
          <div class="text-base font-bold text-slate-800 dark:text-slate-100 mt-1">
            {{ uniqueTeethCount }} teeth
          </div>
          <div v-if="invoiceNumber" class="text-[11px] text-slate-400 mt-1">
            Linked to Invoice: #{{ invoiceNumber }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'

export default {
  name: 'OdontogramChart',
  props: {
    findings: {
      type: Object,
      default: () => ({}),
    },
    conditions: {
      type: Array,
      default: () => [],
    },
    selectedTeeth: {
      type: Array,
      default: () => [],
    },
    patientName: {
      type: String,
      default: '',
    },
    invoiceNumber: {
      type: String,
      default: '',
    },
  },
  setup() {
    const { tm } = useI18n({
      inheritLocale: true,
      messages: lang,
    })
    return { tm }
  },
  data() {
    return {
      activeFilter: 'all',
      permanent: {
        upperRight: [18, 17, 16, 15, 14, 13, 12, 11],
        upperLeft: [21, 22, 23, 24, 25, 26, 27, 28],
        lowerRight: [48, 47, 46, 45, 44, 43, 42, 41],
        lowerLeft: [31, 32, 33, 34, 35, 36, 37, 38],
      },
      primary: {
        upperRight: [55, 54, 53, 52, 51],
        upperLeft: [61, 62, 63, 64, 65],
        lowerRight: [85, 84, 83, 82, 81],
        lowerLeft: [71, 72, 73, 74, 75],
      },
      surfaces: ['top', 'left', 'center', 'right', 'bottom'],
      polygons: {
        top: '9,7 91,7 70,29 30,29',
        left: '7,9 29,30 29,70 7,91',
        center: '34,34 66,34 66,66 34,66',
        right: '93,9 71,30 71,70 93,91',
        bottom: '9,93 30,71 70,71 91,93',
      },
    }
  },
  computed: {
    conditionList() {
      if (this.conditions && this.conditions.length > 0) {
        return this.conditions.map((c) => ({
          id: c.id,
          value: c.code || c.value,
          label: c.name || c.label,
          color: c.default_color || c.color || '#d83c43',
        }))
      }
      return [
        { id: 1, value: 'caries', label: 'Caries / decay', color: '#d83c43' },
        { id: 2, value: 'restoration', label: 'Existing restoration', color: '#2f66cf' },
        { id: 3, value: 'planned', label: 'Treatment planned', color: '#e59b26' },
        { id: 4, value: 'completed', label: 'Completed treatment', color: '#319b62' },
        { id: 5, value: 'missing', label: 'Missing tooth', color: '#707782' },
        { id: 6, value: 'crown', label: 'Crown', color: '#8b5bc7' },
        { id: 7, value: 'fracture', label: 'Fracture', color: '#8a5a38' },
        { id: 8, value: 'sealant', label: 'Sealant', color: '#169d9a' },
      ]
    },
    uniqueTeethCount() {
      const teethSet = new Set()
      Object.values(this.findings).forEach((f) => {
        if (f.tooth) teethSet.add(String(f.tooth))
      })
      return teethSet.size
    },
  },
  methods: {
    keyFor(tooth, surface) {
      return `${tooth}-${surface}`
    },
    getToothClass(num, type) {
      if (this.activeFilter === 'all') return ''
      return this.activeFilter === type ? '' : 'opacity-20 pointer-events-none'
    },
    getSurfaceFill(tooth, surface) {
      const k = this.keyFor(tooth, surface)
      if (this.findings[k] && this.findings[k].color) {
        return this.findings[k].color
      }
      const wholeK = this.keyFor(tooth, 'whole')
      if (this.findings[wholeK] && this.findings[wholeK].color) {
        return this.findings[wholeK].color
      }
      return '#ffffff'
    },
    getWholeToothStyle(tooth) {
      const wholeK = this.keyFor(tooth, 'whole')
      if (this.findings[wholeK] && this.findings[wholeK].color) {
        return {
          background: this.findings[wholeK].color,
          color: '#ffffff',
          fontWeight: '700',
          borderRadius: '4px',
        }
      }
      // Highlight teeth selected as "Treatment Teeth" on a service/product,
      // matching how Edit Invoice highlights the active row's teeth.
      if ((this.selectedTeeth || []).some((t) => String(t) === String(tooth))) {
        return {
          background: '#eff6ff',
          color: '#1d4ed8',
          fontWeight: '700',
          border: '1px solid #93c5fd',
        }
      }
      return {}
    },
    getToothTitle(tooth, surface) {
      const k = this.keyFor(tooth, surface)
      const f = this.findings[k]
      if (!f) return `Tooth ${tooth}${surface === 'whole' ? '' : `, ${surface}`}`
      const label = this.getConditionLabel(f.condition_id, f.condition_code)
      const note = f.note ? ` - ${f.note}` : ''
      return `Tooth ${tooth}${surface === 'whole' ? '' : `, ${surface}`} - ${label} (${f.status || 'observed'})${note}`
    },
    getConditionLabel(condId, condCode) {
      if (condId) {
        const found = this.conditionList.find((c) => c.id === condId)
        if (found) return found.label
      }
      if (condCode) {
        const found = this.conditionList.find((c) => c.value === condCode)
        if (found) return found.label
      }
      return 'Marking'
    },
  },
}
</script>

<style scoped>
.paper-shell {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 16px;
  padding: 14px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
}

.paper {
  background: #fffefa;
  border: 1px solid #d2d0c8;
  padding: 24px 26px 22px;
  box-shadow: inset 0 0 0 1px #ffffffb0;
}

.paper-heading {
  font-family: Arial, Helvetica, sans-serif;
  font-size: 18px;
  font-weight: 800;
  font-style: italic;
  letter-spacing: -0.02em;
  color: #2a2a2a;
  margin: 0 0 16px;
}

.paper-heading span {
  font-weight: 500;
  font-size: 15px;
  letter-spacing: 0;
}

.chart-scroll {
  overflow-x: auto;
  padding: 0 0 6px;
}

.chart-inner {
  min-width: 1090px;
  padding: 8px 0 0;
}

.arch-row {
  display: flex;
  align-items: stretch;
  justify-content: center;
  gap: 12px;
  min-width: max-content;
}

.arch-side {
  display: grid;
  grid-template-columns: repeat(8, 54px);
  gap: 9px;
  align-items: stretch;
}

.midline {
  width: 5px;
  min-width: 5px;
  background: #171717;
  align-self: stretch;
  margin: 0;
}

.tooth-slot {
  width: 54px;
  min-height: 80px;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  transition: opacity 0.15s;
}

.tooth-slot.empty {
  pointer-events: none;
}

.tooth {
  width: 54px;
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
}

.tooth-number {
  border: 0;
  background: transparent;
  color: #262626;
  border-radius: 3px;
  font-size: 14px;
  line-height: 20px;
  height: 22px;
  width: 100%;
  padding: 0;
  font-weight: 600;
  text-align: center;
  cursor: default;
}

.tooth-face {
  width: 43px;
  height: 51px;
  display: block;
  overflow: visible;
}

.tooth-face polygon {
  stroke: #252525;
  stroke-width: 2.6;
  stroke-linejoin: miter;
  cursor: default;
}

.primary-tooth .tooth-face {
  width: 35px;
  height: 31px;
}

.primary-tooth .tooth-number {
  font-size: 12px;
  height: 20px;
  line-height: 18px;
}

.upper-perm .tooth-number { order: 0; }
.upper-perm .tooth-face { order: 1; }
.lower-perm .tooth-face { order: 0; }
.lower-perm .tooth-number { order: 1; }
.primary-tooth .tooth-face { order: 0; }
.primary-tooth .tooth-number { order: 1; }
.upper-primary { margin-top: 7px; }
.lower-primary { margin-top: 8px; }
.upper-primary .tooth-slot,
.lower-primary .tooth-slot { min-height: 54px; }

.divider-line {
  display: flex;
  align-items: center;
  gap: 16px;
  margin: 12px 0 9px;
  min-width: 1090px;
  height: 62px;
  color: #151515;
}

.rl-label {
  font-family: Arial, Helvetica, sans-serif;
  font-size: 28px;
  font-weight: 800;
  line-height: 1;
}

.horizontal-rule {
  height: 5px;
  background: #222;
  flex: 1;
}

.divider-midline {
  height: 62px;
  width: 5px;
  min-width: 5px;
  background: #171717;
  margin: 0 4px;
}

.arch-caption {
  font-size: 11px;
  letter-spacing: 0.17em;
  text-transform: uppercase;
  font-weight: 800;
  color: #8c8981;
  text-align: center;
  margin: 6px 0 6px;
}

.legend {
  margin-top: 20px;
  border-top: 1px solid #dcdad3;
  padding-top: 12px;
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
  align-items: center;
}

.legend-title {
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: 0.14em;
  color: #64748b;
  font-weight: 800;
}

.legend-item {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  color: #334155;
  font-weight: 600;
}

.swatch {
  width: 12px;
  height: 12px;
  border-radius: 3px;
  border: 1px solid rgba(0, 0, 0, 0.2);
  display: inline-block;
}

/* Dentition filter buttons */
.filters {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.filter {
  padding: 5px 10px;
  border: 1px solid #cbd5e1;
  background: #fff;
  color: #475569;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.15s;
}

.filter.active {
  background: #eff6ff;
  color: #1d4ed8;
  border-color: #93c5fd;
}

/* Below Grid / Info Cards */
.info-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 14px;
}
</style>
