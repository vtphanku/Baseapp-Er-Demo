/**
 * PrimeVue provides a way to define a theme preset that can be used to style the components.
 * This file defines the SAIT_VT_Preset that is used in the main.js file to style the application.
 * Lara is based off Bootstrap as per the PrimeVue documentation and is the base theme for SAIT VT.
 */
import {definePreset} from '@primevue/themes'
// Lara is based off Bootstrap
import Lara from '@primeuix/themes/lara'

export const SAIT_VT_Preset = definePreset(Lara, {
    /**
     * Global tokens. See this page for documentation: https://primevue.org/theming/styled/
     */
    primitive: {},
    /**
     * Semantic tokens. See this page for documentation: https://primevue.org/theming/styled/
     */
    semantic: {},
    /**
     * Component tokens. See this page for documentation: https://primevue.org/theming/styled/
     */
    components: {
    }
})
