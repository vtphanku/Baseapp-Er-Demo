// Provides an example of how to handle forms within Vue. // @version 2.4.0_857_f2ce55a_2026-02-05_12:53:25

<script>
// @see https://www.primefaces.org/primevue/tooltip
import Card from 'primevue/card';
import Timeline from 'primevue/timeline';
import PageTitleManager from '@/composables/PageTitleManager.js';

export default {
  // Name of the component.
  name: 'TimelineExample',

  setup() {},

  created() {
    this.pageTitleManager = new PageTitleManager(this.pageTitle);
  },

  // Mounting actions.
  mounted() {},

  // Setting up data points for this component.
  data() {
    return {
      pageTitle: 'Timeline Example',
      // Determines if the loading overlay is showing.
      isLoading: false,
      nextDisabled: false,
      previousDisabled: true,
      timeLineIndex: 0,
      completedStateIcon: 'pi-circle-fill',
      uncompletedStateIcon: 'pi-circle',

      iconList: [
        'pi-circle',
        'pi-camera',
        'pi-caret-up',
        'pi-check',
        'pi-car',
        'pi-eject',
        'pi-github',
        'pi-image',
        'pi-lock-open',
        'pi-paperclip'
      ],

      timelineEvents: [
        {
          label: 'Step 1',
          otherContent: 'Candy',
          subTitle: 'Etiam scelerisque sollicitudin',
          content:
            'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus a orci vulputate, rutrum ante at, mollis ligula.',
          icon: 'pi ',
          stateIcon: 'pi-circle-fill'
        },
        {
          label: 'Step 2',
          otherContent: 'Cindy',
          subTitle: 'Lorem ipsum dolor',
          content: 'Morbi ac metus et lacus porttitor venenatis. Proin et ornare nisi. ',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        },
        {
          label: 'Step 3',
          otherContent: 'John',
          subTitle: 'gravida purus et mauris',
          content:
            'Mauris imperdiet, lorem vel efficitur pharetra, purus augue congue augue, ut dapibus sapien arcu non ligula. Nullam ut erat nulla.',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        },
        {
          label: 'Step 4',
          otherContent: 'Bob',
          subTitle: 'Aliquam et aliquet',
          content: 'Mauris sit amet ipsum ut erat ornare aliquet. Ut tincidunt risus at luctus luctus.',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        },
        {
          label: 'Step 5',
          otherContent: 'Steve',
          subTitle: 'Praesent euismod',
          content: 'Duis gravida purus et mauris cursus, ut lobortis nulla facilisis. ',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        },
        {
          label: 'Step 6',
          otherContent: 'Hunter',
          subTitle: 'dictum non',
          content: 'Donec hendrerit varius quam vel eleifend. ',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        },
        {
          label: 'Step 7',
          otherContent: 'Dylan',
          subTitle: 'Nulla ut nibh nec enim',
          content: 'Cras mollis ante sit amet justo blandit tincidunt. ',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        },
        {
          label: 'Step 8',
          otherContent: 'Matt',
          subTitle: 'Vivamus a orci vulputate',
          content: 'Suspendisse ut convallis odio. Aliquam erat volutpat.',
          icon: 'pi ',
          stateIcon: 'pi-circle'
        }
      ]
    };
  },

  emits: {},
  /*
   * Registers any Vue directives needed.
   */
  directives: {},
  // Registering the other components used in this component.
  components: {
    Card,
    Timeline
  },
  // Methods available in this component.
  methods: {
    getRandomIcon() {
      let min = 0,
        max = this.iconList.length - 1;

      return this.iconList[Math.floor(Math.random() * (max - min + 1) + min)];
    },

    markStateIconsUpToIndex() {
      for (let i = 0; i < this.timelineEvents.length; i++) {
        if (i <= this.timeLineIndex) {
          this.timelineEvents[i].stateIcon = this.completedStateIcon;
        } else {
          this.timelineEvents[i].stateIcon = this.uncompletedStateIcon;
        }
      }
    },

    enableButtons() {
      this.previousDisabled = false;
      this.nextDisabled = false;
    },

    increaseIndex() {
      this.enableButtons();

      if (++this.timeLineIndex >= this.timelineEvents.length - 1) {
        this.timeLineIndex = this.timelineEvents.length - 1;
        this.nextDisabled = true;
      }

      this.markStateIconsUpToIndex();
    },

    decreaseIndex() {
      this.enableButtons();

      if (--this.timeLineIndex <= 0) {
        this.timeLineIndex = 0;
        this.previousDisabled = true;
      }

      this.markStateIconsUpToIndex();
    }
  },
  watch: {}
};
</script>

<template>
  <section class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h1>{{ pageTitle }}</h1>
      </div>
    </div>
    <div class="row">
      <div class="col-12 col-md-3">
        <Card>
          <template #title> Vertical Default </template>
          <template #content>
            <Timeline :value="timelineEvents">
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12 col-md-3">
        <Card>
          <template #title> Vertical Opposite Content </template>
          <template #content>
            <Timeline :value="timelineEvents">
              <template #opposite="slotProps">
                <small class="p-text-secondary">{{ slotProps.item.otherContent }}</small>
              </template>
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12 col-md-3">
        <Card>
          <template #title> Vertical Custom Markers </template>
          <template #content>
            <Timeline :value="timelineEvents">
              <template #marker="slotProps">
                <i :class="slotProps.item.icon + getRandomIcon()"></i>
              </template>
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12 col-md-3">
        <Card>
          <template #title> Vertical Alternate </template>
          <template #content>
            <Timeline
              :value="timelineEvents"
              align="alternate">
              <template #opposite="slotProps">
                <small class="p-text-secondary">{{ slotProps.item.otherContent }}</small>
              </template>
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
    </div>
    <div class="row">
      <div class="col-12 col-md-8">
        <Card>
          <template #title> Vertical cards </template>
          <template #content>
            <Timeline :value="timelineEvents">
              <template #content="slotProps">
                <Card>
                  <template #title>
                    {{ slotProps.item.label }}
                  </template>
                  <template #subtitle>
                    {{ slotProps.item.subTitle }}
                  </template>
                  <template #content>
                    {{ slotProps.item.content }}
                  </template>
                </Card>
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12 col-md-4">
        <Card>
          <template #title> Vertical icon control </template>
          <template #content>
            <div class="row">
              <div class="col-6">
                <Timeline :value="timelineEvents">
                  <template #marker="slotProps">
                    <i :class="slotProps.item.icon + slotProps.item.stateIcon"></i>
                  </template>
                  <template #content="slotProps">
                    {{ slotProps.item.label }}
                  </template>
                </Timeline>
              </div>
              <div class="col-6">
                Current index: {{ timeLineIndex }}<br /><br />
                <button
                  class="btn btn-primary"
                  :disabled="previousDisabled"
                  @click="decreaseIndex">
                  Previous
                </button>
                <br /><br />
                <button
                  class="btn btn-primary"
                  :disabled="nextDisabled"
                  @click="increaseIndex">
                  Next
                </button>
              </div>
            </div>
          </template>
        </Card>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <Card>
          <template #title> Horizontal Default </template>
          <template #content>
            <Timeline
              :value="timelineEvents"
              layout="horizontal"
              align="bottom"
              class="horizontal_timeline">
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12">
        <Card>
          <template #title> Horizontal Custom Markers </template>
          <template #content>
            <Timeline
              :value="timelineEvents"
              layout="horizontal"
              align="bottom"
              class="horizontal_timeline">
              <template #marker="slotProps">
                <i :class="slotProps.item.icon + getRandomIcon()"></i>
              </template>
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12">
        <Card>
          <template #title> Horizontal Alternate </template>
          <template #content>
            <Timeline
              :value="timelineEvents"
              layout="horizontal"
              class="horizontal_timeline"
              align="alternate">
              <template #opposite="slotProps">
                <small class="p-text-secondary">{{ slotProps.item.otherContent }}</small>
              </template>
              <template #content="slotProps">
                {{ slotProps.item.label }}
              </template>
            </Timeline>
          </template>
        </Card>
      </div>
      <div class="col-12">
        <Card>
          <template #title> Horizontal icon control </template>
          <template #content>
            <div class="row">
              <div class="col-12">
                <Timeline
                  :value="timelineEvents"
                  layout="horizontal"
                  class="horizontal_timeline">
                  <template #marker="slotProps">
                    <i :class="slotProps.item.icon + slotProps.item.stateIcon"></i>
                  </template>
                  <template #content="slotProps">
                    {{ slotProps.item.label }}
                  </template>
                </Timeline>
              </div>
              <div class="col-12">
                Current index: {{ timeLineIndex }}<br /><br />
                <button
                  class="btn btn-primary"
                  :disabled="previousDisabled"
                  @click="decreaseIndex">
                  Previous
                </button>
                <br /><br />
                <button
                  class="btn btn-primary"
                  :disabled="nextDisabled"
                  @click="increaseIndex">
                  Next
                </button>
              </div>
            </div>
          </template>
        </Card>
      </div>
    </div>
  </section>
</template>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style>
.max-width {
  width: 100%;
  height: 300px;
}

.horizontal_timeline.p-timeline-horizontal .p-timeline-event:last-child .p-timeline-event-content {
  white-space: nowrap;
}
</style>
