/**
 * PrimeVue provides a way to define a theme preset that can be used to style the components.
 * This file defines the SAIT_VT_Preset that is used in the main.js file to style the application.
 * Lara is based off Bootstrap as per the PrimeVue documentation and is the base theme for SAIT VT.
 */
import {definePreset} from '@primevue/themes'
// Lara is based off Bootstrap
import Lara from '@primeuix/themes/lara'

export const SAIT_VT_Preset = definePreset(Lara, {
    primitive: {
        borderRadius: {
            none: '0',
            xs: '2px',
            sm: '4px',
            md: '6px',
            lg: '8px',
            xl: '12px'
        },
        maroon: {
            50: '#F3E8EC',
            100: '#E7D2D9',
            150: '#DABBC6',
            200: '#CFA5B3',
            250: '#C28FA0',
            300: '#B6798D',
            350: '#AB637A',
            400: '#9E4C67',
            450: '#923654',
            500: '#861F41',
            550: '#791C3B',
            600: '#6B1934',
            650: '#5E162E',
            700: '#501327',
            750: '#431021',
            800: '#360C1A',
            850: '#280913',
            900: '#1B060D',
            950: '#0D0306'
        },
        burntOrange: {
            500: '#E5751F',
            550: '#CD6921',
            600: '#B65E1E',
            650: '#A0521A',
            700: '#894616',
            750: '#723B13',
            800: '#5B2F0F',
            850: '#44230B',
            900: '#2E1707',
            950: '#170C04'
        },
        hokieStone: {
            50: '#F1F1F2',
            100: '#E3E4E5',
            150: '#D5D6D7',
            200: '#C8C9CA',
            250: '#BABBBD',
            300: '#ACAEB0',
            350: '#9FA1A3',
            400: '#919395',
            450: '#838688',
            500: '#75787b',
            550: '#696C6F',
            600: '#5E6062',
            650: '#525456',
            700: '#46484A',
            750: '#3B3C3E',
            800: '#2F3031',
            850: '#232425',
            900: '#171819',
            950: '#0C0C0C'
        },
        white: {
            500: '#FFFFFF',
            550: '#E6E6E6',
            600: '#CCCCCC',
            650: '#B3B3B3',
            700: '#999999',
            750: '#808080',
            800: '#666666',
            850: '#4C4C4C',
            900: '#333333',
            950: '#191919'
        },
        purple: {
            50: '#EFE9EF',
            100: '#E0D4E1',
            150: '#D0BDD1',
            200: '#C1A8C2',
            250: '#B192B3',
            300: '#A27DA4',
            350: '#936895',
            400: '#835185',
            450: '#743C76',
            500: '#642667',
            550: '#5A225D',
            600: '#501E52',
            650: '#461B48',
            700: '#3C173E',
            750: '#321334',
            800: '#280F29',
            850: '#1E0B1F',
            900: '#140815',
            950: '#0A040A'
        },
        pink: {
            50: '#FAE6EE',
            100: '#F5CCDE',
            150: '#F0B3CD',
            200: '#EB99BC',
            250: '#E780AC',
            300: '#E2669B',
            350: '#DD4D8A',
            400: '#D83379',
            450: '#D31A69',
            500: '#CE0058',
            550: '#B9004F',
            600: '#A50046',
            650: '#90003E',
            700: '#7C0035',
            750: '#67002C',
            800: '#520023',
            850: '#3E001A',
            900: '#290012',
            950: '#150009'
        },
        yellow: {
            50: '#FEFDEC',
            100: '#FDFBDA',
            150: '#FDF9C8',
            200: '#FCF7B6',
            250: '#FBF4A3',
            300: '#FAF291',
            350: '#F9F07F',
            400: '#F9EE6D',
            450: '#F8EC5B',
            500: '#F7EA48',
            550: '#DED341',
            600: '#C6BB3A',
            650: '#ADA432',
            700: '#948C2B',
            750: '#7C7524',
            800: '#635E1D',
            850: '#4A4616',
            900: '#312F0E',
            950: '#191707'
        },
        teal: {
            50: '#EDF3F4',
            100: '#DCE7E9',
            150: '#CADADD',
            200: '#B9CED3',
            250: '#A7C2C7',
            300: '#96B6BC',
            350: '#85AAB2',
            400: '#739DA6',
            450: '#62919B',
            500: '#508590',
            550: '#487882',
            600: '#406A73',
            650: '#385D65',
            700: '#305056',
            750: '#284348',
            800: '#20353A',
            850: '#18282B',
            900: '#101B1D',
            950: '#080D0E'
        },
        turquoise: {
            50: '#E9FBF9',
            100: '#D5F7F3',
            150: '#BFF2ED',
            200: '#ABEEE7',
            250: '#95EAE1',
            300: '#80E6DC',
            350: '#6CE2D6',
            400: '#56DDD0',
            450: '#42D9CA',
            500: '#2CD5C4',
            550: '#28C0B0',
            600: '#23AA9D',
            650: '#1F9589',
            700: '#1A8076',
            750: '#166B62',
            800: '#12554E',
            850: '#0D403B',
            900: '#092B27',
            950: '#041514'
        },
        grey: {
            50: '#FBFAFA',
            100: '#F7F6F5',
            150: '#F3F1EF',
            200: '#EFEDEA',
            250: '#EBE8E5',
            300: '#E7E4E0',
            350: '#E3E0DB',
            400: '#DFDBD5',
            450: '#DBD7D0',
            500: '#D7D2CB',
            550: '#C2BDB7',
            600: '#ACA8A2',
            650: '#97938E',
            700: '#817E7A',
            750: '#6C6966',
            800: '#565451',
            850: '#403F3D',
            900: '#2B2A29',
            950: '#151514'
        },
        smoke: {
            50: '#FAF9FA',
            150: '#F2F0F2',
            500: '#E5E1E6',
            550: '#CECBCF',
            600: '#B7B4B8',
            650: '#A09EA1',
            700: '#89878A',
            750: '#737173',
            800: '#5C5A5C',
            850: '#454345',
            900: '#2E2D2E',
            950: '#171617'
        },
        impactOrange: {
            50: '#FAEDE6',
            100: '#F4DCCC',
            150: '#EFCAB3',
            200: '#EAB999',
            250: '#E5A780',
            300: '#DF9566',
            350: '#DA844D',
            400: '#D57233',
            450: '#CF611A',
            500: '#CA4F00',
            550: '#B64700',
            600: '#A23F00',
            650: '#8D3700',
            700: '#792F00',
            750: '#652800',
            800: '#512000',
            850: '#3D1800',
            900: '#281000',
            950: '#140800'
        }
    },
    semantic: {
        transitionDuration: '0.2s',
        focusRing: {
            width: '2px',
            style: 'dashed',
            color: '{white.500}',
            offset: '3px',
            shadow: 'none'
        },
        disabledOpacity: '0.38',
        iconSize: '1rem',
        anchorGutter: '0',
        primary: {
            50: '{impactOrange.50}',
            100: '{impactOrange.100}',
            150: '{impactOrange.150}',
            200: '{impactOrange.200}',
            250: '{impactOrange.250}',
            300: '{impactOrange.300}',
            350: '{impactOrange.350}',
            400: '{impactOrange.400}',
            450: '{impactOrange.450}',
            500: '{impactOrange.500}',
            550: '{impactOrange.550}',
            600: '{impactOrange.600}',
            650: '{impactOrange.650}',
            700: '{impactOrange.700}',
            750: '{impactOrange.750}',
            800: '{impactOrange.800}',
            850: '{impactOrange.850}',
            900: '{impactOrange.900}',
            950: '{impactOrange.950}'
        },
        secondary: {
            50: '{maroon.50}',
            100: '{maroon.100}',
            150: '{maroon.150}',
            200: '{maroon.200}',
            250: '{maroon.250}',
            300: '{maroon.300}',
            350: '{maroon.350}',
            400: '{maroon.400}',
            450: '{maroon.450}',
            500: '{maroon.500}',
            550: '{maroon.550}',
            600: '{maroon.600}',
            650: '{maroon.650}',
            700: '{maroon.700}',
            750: '{maroon.750}',
            800: '{maroon.800}',
            850: '{maroon.850}',
            900: '{maroon.900}',
            950: '{maroon.950}'
        },
        floatLabel: {
            focusColor: '{white.500}'
        },
        formField: {
            paddingX: '0.75rem',
            paddingY: '0.75rem',
            sm: {
                fontSize: '0.875rem',
                paddingX: '0.625rem',
                paddingY: '0.625rem'
            },
            lg: {
                fontSize: '1.125rem',
                paddingX: '0.825rem',
                paddingY: '0.825rem'
            },
            borderRadius: '{border.radius.sm}',
            borderColor: '{white.500}',
            focusRing: {
                width: '2px',
                style: 'dashed',
                color: '{white.500}',
                offset: '3px',
                shadow: 'none'
            },
            transitionDuration: '{transition.duration}',
            floatlabel: {
                focusColor: '{white.500}'
            }
        },
        list: {
            padding: '0.5rem 0',
            gap: '0',
            header: {
                padding: '0.75rem 1rem'
            },
            option: {
                padding: '0.75rem 1rem',
                borderRadius: '{border.radius.none}'
            },
            optionGroup: {
                padding: '0.75rem 1rem',
                fontWeight: '700'
            }
        },
        content: {
            borderRadius: '{border.radius.sm}'
        },
        mask: {
            transitionDuration: '0.15s'
        },
        navigation: {
            list: {
                padding: '0.5rem 0',
                gap: '0'
            },
            item: {
                padding: '0.75rem 1rem',
                borderRadius: '{border.radius.none}',
                gap: '0.5rem'
            },
            submenuLabel: {
                padding: '0.75rem 1rem',
                fontWeight: '700'
            },
            submenuIcon: {
                size: '0.875rem'
            }
        },
        overlay: {
            select: {
                borderRadius: '{border.radius.sm}',
                shadow:
                    '0 5px 5px -3px rgba(0,0,0,.2), 0 8px 10px 1px rgba(0,0,0,.14), 0 3px 14px 2px rgba(0,0,0,.12)'
            },
            popover: {
                borderRadius: '{border.radius.sm}',
                padding: '1rem',
                shadow:
                    '0 11px 15px -7px rgba(0,0,0,.2), 0 24px 38px 3px rgba(0,0,0,.14), 0 9px 46px 8px rgba(0,0,0,.12)'
            },
            modal: {
                borderRadius: '{border.radius.sm}',
                padding: '1.5rem',
                shadow:
                    '0 11px 15px -7px rgba(0,0,0,.2), 0 24px 38px 3px rgba(0,0,0,.14), 0 9px 46px 8px rgba(0,0,0,.12)'
            },
            navigation: {
                shadow:
                    '0 2px 4px -1px rgba(0,0,0,.2), 0 4px 5px 0 rgba(0,0,0,.14), 0 1px 10px 0 rgba(0,0,0,.12)'
            }
        },
        colorScheme: {
            light: {
                focusRing: {
                    shadow: '0 0 1px 4px {surface.200}'
                },
                surface: {
                    0: '#ffffff',
                    50: '#fafafa',
                    100: '#f4f4f5',
                    200: '#e4e4e7',
                    300: '#d4d4d8',
                    400: '#a1a1aa',
                    500: '#71717a',
                    600: '#52525b',
                    700: '#3f3f46',
                    800: '#27272a',
                    900: '#18181b',
                    950: '#09090b',
                },
                primary: {
                    color: '{primary.500}',
                    contrastColor: '{surface.0}',
                    hoverColor: '{primary.400}',
                    activeColor: '{primary.300}'
                },
                secondary: {
                    color: '{secondary.500}',
                    contrastColor: '{surface.0}',
                    hoverColor: '{secondary.400}',
                    activeColor: '{secondary.300}'
                },
                highlight: {
                    background: 'color-mix(in srgb, {primary.color}, transparent 88%)',
                    focusBackground: 'color-mix(in srgb, {primary.color}, transparent 76%)',
                    color: '{primary.700}',
                    focusColor: '{primary.800}'
                },
                mask: {
                    background: 'rgba(0,0,0,0.32)',
                    color: '{surface.200}'
                },
                formField: {
                    background: '{surface.0}',
                    disabledBackground: '{surface.300}',
                    filledBackground: '{surface.100}',
                    filledHoverBackground: '{surface.200}',
                    filledFocusBackground: '{surface.100}',
                    borderColor: '{surface.400}',
                    hoverBorderColor: '{surface.900}',
                    focusBorderColor: '{primary.color}',
                    invalidBorderColor: '{red.800}',
                    color: '{surface.900}',
                    disabledColor: '{surface.600}',
                    placeholderColor: '{surface.600}',
                    invalidPlaceholderColor: '{red.800}',
                    floatLabelColor: '{surface.600}',
                    floatLabelFocusColor: '{primary.600}',
                    floatLabelActiveColor: '{surface.600}',
                    floatLabelInvalidColor: '{form.field.invalid.placeholder.color}',
                    iconColor: '{surface.600}',
                    shadow: 'none'
                },
                text: {
                    color: '{surface.900}',
                    hoverColor: '{surface.900}',
                    mutedColor: '{surface.600}',
                    hoverMutedColor: '{surface.600}'
                },
                content: {
                    background: '{surface.0}',
                    hoverBackground: '{surface.100}',
                    borderColor: '{surface.300}',
                    color: '{text.color}',
                    hoverColor: '{text.hover.color}'
                },
                overlay: {
                    select: {
                        background: '{surface.0}',
                        borderColor: '{surface.0}',
                        color: '{text.color}'
                    },
                    popover: {
                        background: '{surface.0}',
                        borderColor: '{surface.0}',
                        color: '{text.color}'
                    },
                    modal: {
                        background: '{surface.0}',
                        borderColor: '{surface.0}',
                        color: '{text.color}'
                    }
                },
                list: {
                    option: {
                        focusBackground: '{surface.100}',
                        selectedBackground: '{highlight.background}',
                        selectedFocusBackground: '{highlight.focus.background}',
                        color: '{text.color}',
                        focusColor: '{text.hover.color}',
                        selectedColor: '{highlight.color}',
                        selectedFocusColor: '{highlight.focus.color}',
                        icon: {
                            color: '{surface.600}',
                            focusColor: '{surface.600}'
                        }
                    },
                    optionGroup: {
                        background: 'transparent',
                        color: '{text.color}'
                    }
                },
                navigation: {
                    item: {
                        focusBackground: '{surface.100}',
                        activeBackground: '{surface.200}',
                        color: '{text.color}',
                        focusColor: '{text.hover.color}',
                        activeColor: '{text.hover.color}',
                        icon: {
                            color: '{surface.600}',
                            focusColor: '{surface.600}',
                            activeColor: '{surface.600}'
                        }
                    },
                    submenuLabel: {
                        background: 'transparent',
                        color: '{text.color}'
                    },
                    submenuIcon: {
                        color: '{surface.600}',
                        focusColor: '{surface.600}',
                        activeColor: '{surface.600}'
                    },
                },
                togglebutton: {
                    focus: {
                        ring: {
                            width: '2px',
                            style: 'dashed',
                            color: '{primary.500}',
                            offset: '3px',
                            shadow: 'none'
                        }
                    }
                }
            },
            dark: {
                focusRing: {
                    shadow: '0 0 1px 4px {surface.700}'
                },
                surface: {
                    0: '#ffffff',
                    50: '#fafafa',
                    100: '#f4f4f5',
                    200: '#e4e4e7',
                    300: '#d4d4d8',
                    400: '#a1a1aa',
                    500: '#71717a',
                    600: '#52525b',
                    700: '#3f3f46',
                    800: '#27272a',
                    900: '#18181b',
                    950: '#09090b',
                },
                primary: {
                    color: '{primary.500}',
                    contrastColor: '{surface.0}',
                    hoverColor: '{primary.300}',
                    activeColor: '{primary.200}'
                },
                secondary: {
                    color: '{secondary.500}',
                    contrastColor: '{surface.0}',
                    hoverColor: '{secondary.300}',
                    activeColor: '{secondary.200}'
                },
                highlight: {
                    background: 'color-mix(in srgb, {primary.400}, transparent 84%)',
                    focusBackground: 'color-mix(in srgb, {primary.400}, transparent 76%)',
                    color: 'rgba(255,255,255,.87)',
                    focusColor: 'rgba(255,255,255,.87)'
                },
                mask: {
                    background: 'rgba(0,0,0,0.6)',
                    color: '{surface.200}'
                },
                formField: {
                    background: '{surface.950}',
                    disabledBackground: '{surface.700}',
                    filledBackground: '{surface.800}',
                    filledHoverBackground: '{surface.700}',
                    filledFocusBackground: '{surface.800}',
                    borderColor: '{surface.600}',
                    hoverBorderColor: '{surface.400}',
                    focusBorderColor: '{white.500}',
                    invalidBorderColor: '{red.300}',
                    color: '{surface.0}',
                    disabledColor: '{surface.400}',
                    placeholderColor: '{surface.400}',
                    invalidPlaceholderColor: '{red.300}',
                    floatLabelColor: '{surface.400}',
                    floatLabelFocusColor: '{primary.color}',
                    floatLabelActiveColor: '{surface.400}',
                    floatLabelInvalidColor: '{form.field.invalid.placeholder.color}',
                    iconColor: '{surface.400}',
                    shadow: 'none'
                },
                text: {
                    color: '{surface.0}',
                    hoverColor: '{surface.0}',
                    mutedColor: '{surface.400}',
                    hoverMutedColor: '{surface.400}'
                },
                content: {
                    background: '{surface.900}',
                    hoverBackground: '{surface.800}',
                    borderColor: '{surface.700}',
                    color: '{text.color}',
                    hoverColor: '{text.hover.color}'
                },
                overlay: {
                    select: {
                        background: '{surface.900}',
                        borderColor: '{surface.900}',
                        color: '{text.color}'
                    },
                    popover: {
                        background: '{surface.900}',
                        borderColor: '{surface.900}',
                        color: '{text.color}'
                    },
                    modal: {
                        background: '{surface.900}',
                        borderColor: '{surface.900}',
                        color: '{text.color}'
                    }
                },
                list: {
                    option: {
                        focusBackground: '{surface.800}',
                        selectedBackground: '{highlight.background}',
                        selectedFocusBackground: '{highlight.focus.background}',
                        color: '{text.color}',
                        focusColor: '{text.hover.color}',
                        selectedColor: '{highlight.color}',
                        selectedFocusColor: '{highlight.focus.color}',
                        icon: {
                            color: '{surface.400}',
                            focusColor: '{surface.400}'
                        }
                    },
                    optionGroup: {
                        background: 'transparent',
                        color: '{text.muted.color}'
                    }
                },
                navigation: {
                    item: {
                        focusBackground: '{surface.800}',
                        activeBackground: '{surface.700}',
                        color: '{text.color}',
                        focusColor: '{text.hover.color}',
                        activeColor: '{text.hover.color}',
                        icon: {
                            color: '{surface.400}',
                            focusColor: '{surface.400}',
                            activeColor: '{surface.400}'
                        }
                    },
                    submenuLabel: {
                        background: 'transparent',
                        color: '{text.muted.color}'
                    },
                    submenuIcon: {
                        color: '{surface.400}',
                        focusColor: '{surface.400}',
                        activeColor: '{surface.400}'
                    }
                },
            }
        }
    },
    /**
     * Component tokens. See this page for documentation: https://primevue.org/theming/styled/
     */
    components: {
        /**
         * The Following is left here as an example only.
         */
        // togglebutton: {
        //     focus: {
        //         ring: {
        //             width: '2px',
        //             style: 'dashed',
        //             color: '{primary.500}',
        //             offset: '3px',
        //             shadow: 'none'
        //         }
        //     },
        //     checked: {
        //         background: '{primary.500}',
        //         borderColor: '{primary.500}',
        //         color: '{surface.0}',
        //         focus: {
        //             ring: {
        //                 width: '2px',
        //                 style: 'dashed',
        //                 color: '{primary.500}',
        //                 offset: '3px',
        //                 shadow: 'none'
        //             }
        //         }
        //     }
        // },
    }
})
