<?php

/**
 * Gutentor Repeater Item attribute
 *
 *
 * @since      1.0.0
 * @package    Gutentor
 * @author     Gutentor <info@gutentor.com>
 */
$gutentor_repeater_attr_data = array(

    /*single item title*/
    'blockSingleItemTitleEnable' => array(
        'type'    => 'boolean',
        'default' => true,
    ),
    'blockSingleItemTitleTag'           => array(
        'type' => 'string',
        'default' => 'h3'
    ),
    'blockSingleItemTitleColor'           => array(
        'type' => 'object',
        'default'=> array(
            'enable' => 'false',
            'hex' => '#111111',
        )
    ),
    'blockSingleItemTitleTypography'           => array(
        'type' => 'object',
        'default' => array(
            'fontType'   => 'default',
            'systemFont' => '',
            'googleFont' => '',
            'customFont' => '',

            'desktopFontSize' => '',
            'tabletFontSize'  => '',
            'mobileFontSize'  => '',

            'fontWeight'     => '',
            'textTransform'  => '',
            'fontStyle'      => '',
            'textDecoration' => '',

            'desktopLineHeight' => '',
            'tabletLineHeight'  => '',
            'mobileLineHeight'  => '',

            'desktopLetterSpacing' => '',
            'tabletLetterSpacing'  => '',
            'mobileLetterSpacing'  => '',
        )
    ),
    'blockSingleItemTitleMargin' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',

            'tabletTop'    => '',
            'tabletRight'  => '',
            'tabletBottom' => '',
            'tabletLeft'   => '',

            'mobileTop'    => '',
            'mobileRight'  => '',
            'mobileBottom' => '',
            'mobileLeft'   => '',

        )
    ),
    'blockSingleItemTitlePadding' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',

            'tabletTop'    => '',
            'tabletRight'  => '',
            'tabletBottom' => '',
            'tabletLeft'   => '',

            'mobileTop'    => '',
            'mobileRight'  => '',
            'mobileBottom' => '',
            'mobileLeft'   => '',

        )
    ),

    /* single item description*/
    'blockSingleItemDescriptionEnable' => array(
        'type'    => 'boolean',
        'default' => true,
    ),
    'blockSingleItemDescriptionTag'           => array(
        'type' => 'string',
        'default' => 'p'
    ),
    'blockSingleItemDescriptionColor'           => array(
        'type' => 'object',
        'default'=> array(
            'enable' => 'false',
            'hex' => '#111111',
        )
    ),
    'blockSingleItemDescriptionTypography'           => array(
        'type' => 'object',
        'default' => array(
            'fontType'   => 'default',
            'systemFont' => '',
            'googleFont' => '',
            'customFont' => '',

            'desktopFontSize' => '',
            'tabletFontSize'  => '',
            'mobileFontSize'  => '',

            'fontWeight'     => '',
            'textTransform'  => '',
            'fontStyle'      => '',
            'textDecoration' => '',

            'desktopLineHeight' => '',
            'tabletLineHeight'  => '',
            'mobileLineHeight'  => '',

            'desktopLetterSpacing' => '',
            'tabletLetterSpacing'  => '',
            'mobileLetterSpacing'  => '',
        )
    ),
    'blockSingleItemDescriptionMargin' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',

            'tabletTop'    => '',
            'tabletRight'  => '',
            'tabletBottom' => '',
            'tabletLeft'   => '',

            'mobileTop'    => '',
            'mobileRight'  => '',
            'mobileBottom' => '',
            'mobileLeft'   => '',

        )
    ),
    'blockSingleItemDescriptionPadding' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',

            'tabletTop'    => '',
            'tabletRight'  => '',
            'tabletBottom' => '',
            'tabletLeft'   => '',

            'mobileTop'    => '',
            'mobileRight'  => '',
            'mobileBottom' => '',
            'mobileLeft'   => '',

        )
    ),

    /*single item button*/
    'blockSingleItemButtonEnable' => array(
        'type'    => 'boolean',
        'default' => false,
    ),
    'blockSingleItemButtonLinkOptions' => array(
        'type' => 'object',
        'default' => array(
            'openInNewTab' => false,
            'rel'          => '',
        ),
    ),
    'blockSingleItemButtonColor'    => array(
        'type' => 'object',
        'default' => array(
            'enable' => true,
            'normal' => array(
                'hex' => '#275cf6',
                'rgb' => array(
                    'r' => '39',
                    'g' => '92',
                    'b' => '246',
                    'a' => '1',
                )
            ),
            'hover' => array(
                'hex' => '#1949d4',
                'rgb' => array(
                    'r' => '25',
                    'g' => '73',
                    'b' => '212',
                    'a' => '1',
                )
            ),
        )
    ),
    'blockSingleItemButtonTextColor'    => array(
        'type' => 'object',
        'default' => array(
            'enable' => true,
            'normal' => array(
                'hex' => '#fff',
            ),
            'hover'=>'',
        )
    ),
    'blockSingleItemButtonMargin'    => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',
            'tabletTop'     => '',
            'tabletRight'   => '',
            'tabletBottom'  => '',
            'tabletLeft'    => '',
            'mobileTop'     => '',
            'mobileRight'   => '',
            'mobileBottom'  => '',
            'mobileLeft'    => '',
        )
    ),
    'blockSingleItemButtonPadding'    => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '10',
            'desktopRight'  => '15',
            'desktopBottom' => '10',
            'desktopLeft'   => '15',
            'tabletTop'     => '10',
            'tabletRight'   => '15',
            'tabletBottom'  => '10',
            'tabletLeft'    => '15',
            'mobileTop'     => '10',
            'mobileRight'   => '15',
            'mobileBottom'  => '10',
            'mobileLeft'    => '15',
        ),
    ),
    'blockSingleItemButtonIconOptions' => array(
        'type' => 'object',
        'default' => array(
            'position' => 'hide',
            'size'     => '',
        )
    ),
    'blockSingleItemButtonIconMargin' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',
            'tabletTop'     => '',
            'tabletRight'   => '',
            'tabletBottom'  => '',
            'tabletLeft'    => '',
            'mobileTop'     => '',
            'mobileRight'   => '',
            'mobileBottom'  => '',
            'mobileLeft'    => '',
        )
    ),
    'blockSingleItemButtonIconPadding' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',
            'tabletTop'     => '',
            'tabletRight'   => '',
            'tabletBottom'  => '',
            'tabletLeft'    => '',
            'mobileTop'     => '',
            'mobileRight'   => '',
            'mobileBottom'  => '',
            'mobileLeft'    => '',
        )
    ),
    'blockSingleItemButtonBorder' => array(
        'type' => 'object',
        'default' => array(
            'borderStyle'        => '',
            'borderTop'          => '',
            'borderRight'        => '',
            'borderBottom'       => '',
            'borderLeft'         => '',
            'borderColorNormal'  => '',
            'borderColorHover'   => '',
            'borderRadiusType'   => 'px',
            'borderRadiusTop'    => '3',
            'borderRadiusRight'  => '3',
            'borderRadiusBottom' => '3',
            'borderRadiusLeft'   => '3',
        )
    ),
    'blockSingleItemButtonBoxShadow'    => array(
        'type' => 'object',
        'default' => array(
            'boxShadowColor'    => '',
            'boxShadowX'        => '',
            'boxShadowY'        => '',
            'boxShadowBlur'     => '',
            'boxShadowSpread'   => '',
            'boxShadowPosition' => '',
        )
    ),
    'blockSingleItemButtonTypography'    => array(
        'type' => 'object',
        'default' => array(
            'fontType'             => 'system',
            'systemFont'           => '',
            'googleFont'           => '',
            'customFont'           => '',

            'desktopFontSize'      => '14',
            'tabletFontSize'       => '14',
            'mobileFontSize'       => '14',

            'fontWeight'           => '',
            'textTransform'        =>'normal',
            'fontStyle'            => '',
            'textDecoration'      => '',

            'desktopLineHeight'    => '',
            'tabletLineHeight'     => '',
            'mobileLineHeight'     => '',

            'desktopLetterSpacing' => '',
            'tabletLetterSpacing'  => '',
            'mobileLetterSpacing'  => ''
        )
    ),

    /* single item box title*/
    'blockSingleItemBoxColor' => array(
        'type' => 'object',
        'default' => array(
            'enable'       => true,
            'normal'     => '',
            'hover'     => '',
        )
    ),
    'blockSingleItemBoxBorder' => array(
        'type' => 'object',
        'default' => array(
            'borderStyle'        => '',
            'borderTop'          => '',
            'borderRight'        => '',
            'borderBottom'       => '',
            'borderLeft'         => '',
            'borderColorNormal'  => '',
            'borderColorHover'   => '',
            'borderRadiusType'   => 'px',
            'borderRadiusTop'    => '3',
            'borderRadiusRight'  => '3',
            'borderRadiusBottom' => '3',
            'borderRadiusLeft'   => '3',
        )
    ),
    'blockSingleItemBoxShadowOptions'    => array(
        'type' => 'object',
        'default' => array(
            'boxShadowColor'    => '',
            'boxShadowX'        => '',
            'boxShadowY'        => '',
            'boxShadowBlur'     => '',
            'boxShadowSpread'   => '',
            'boxShadowPosition' => '',
        )
    ),
    'blockSingleItemBoxMargin' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',

            'tabletTop'    => '',
            'tabletRight'  => '',
            'tabletBottom' => '',
            'tabletLeft'   => '',

            'mobileTop'    => '',
            'mobileRight'  => '',
            'mobileBottom' => '',
            'mobileLeft'   => '',

        )
    ),
    'blockSingleItemBoxPadding' => array(
        'type' => 'object',
        'default' => array(
            'type'          => 'px',
            'desktopTop'    => '',
            'desktopRight'  => '',
            'desktopBottom' => '',
            'desktopLeft'   => '',

            'tabletTop'    => '',
            'tabletRight'  => '',
            'tabletBottom' => '',
            'tabletLeft'   => '',

            'mobileTop'    => '',
            'mobileRight'  => '',
            'mobileBottom' => '',
            'mobileLeft'   => '',
        )
    ),
);

/**
 * Repeater Attributes Default Value
 *
 * @since      1.0.0
 * @package    Gutentor
 * @author     Gutentor <info@gutentor.com>
 */
if(!function_exists('gutentor_add_repeater_single_item_attr')){

    function gutentor_add_repeater_single_item_attr($attr){

        $gutentor_repeater_attr_default_val = [

            /*single item title*/
            'blockSingleItemTitleEnable'           => true,
            'blockSingleItemTitleTag'              => 'h3',
            'blockSingleItemTitleColor'            => [
                'enable' => false,
                'normal' => '',
                'hover' => '',
            ],
            'blockSingleItemTitleTypography'       => [

                'fontType'   => '',
                'systemFont' => '',
                'googleFont' => '',
                'customFont' => '',

                'desktopFontSize' => '',
                'tabletFontSize'  => '',
                'mobileFontSize'  => '',

                'fontWeight'        => '',
                'textTransform'     => '',
                'fontStyle'         => '',
                'textDecoration'    => '',
                'desktopLineHeight' => '',
                'tabletLineHeight'  => '',
                'mobileLineHeight'  => '',

                'desktopLetterSpacing' => '',
                'tabletLetterSpacing'  => '',
                'mobileLetterSpacing'  => '',

            ],
            'blockSingleItemTitleMargin'           => [

                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',

                'tabletTop'    => '',
                'tabletRight'  => '',
                'tabletBottom' => '',
                'tabletLeft'   => '',

                'mobileTop'    => '',
                'mobileRight'  => '',
                'mobileBottom' => '',
                'mobileLeft'   => '',

            ],
            'blockSingleItemTitlePadding'          => [

                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',

                'tabletTop'    => '',
                'tabletRight'  => '',
                'tabletBottom' => '',
                'tabletLeft'   => '',

                'mobileTop'    => '',
                'mobileRight'  => '',
                'mobileBottom' => '',
                'mobileLeft'   => '',

            ],

            /*single item description*/
            'blockSingleItemDescriptionEnable'     => true,
            'blockSingleItemDescriptionTag'        => 'p',
            'blockSingleItemDescriptionColor'      => [
                'enable' => false,
                'normal' => '',
                'hover' => '',
            ],
            'blockSingleItemDescriptionTypography' => [

                'fontType'   => '',
                'systemFont' => '',
                'googleFont' => '',
                'customFont' => '',

                'desktopFontSize' => '',
                'tabletFontSize'  => '',
                'mobileFontSize'  => '',

                'fontWeight'        => '',
                'textTransform'     => '',
                'fontStyle'         => '',
                'textDecoration'    => '',
                'desktopLineHeight' => '',
                'tabletLineHeight'  => '',
                'mobileLineHeight'  => '',

                'desktopLetterSpacing' => '',
                'tabletLetterSpacing'  => '',
                'mobileLetterSpacing'  => '',

            ],
            'blockSingleItemDescriptionMargin'     => [

                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',

                'tabletTop'    => '',
                'tabletRight'  => '',
                'tabletBottom' => '',
                'tabletLeft'   => '',

                'mobileTop'    => '',
                'mobileRight'  => '',
                'mobileBottom' => '',
                'mobileLeft'   => '',
            ],
            'blockSingleItemDescriptionPadding'    => [

                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',

                'tabletTop'    => '',
                'tabletRight'  => '',
                'tabletBottom' => '',
                'tabletLeft'   => '',

                'mobileTop'    => '',
                'mobileRight'  => '',
                'mobileBottom' => '',
                'mobileLeft'   => '',
            ],

            /*single item button*/
            'blockSingleItemButtonEnable'      => false,
            'blockSingleItemButtonLinkOptions' => [
                'openInNewTab' => false,
                'rel'          => '',
            ],
            'blockSingleItemButtonColor'       => [
                'enable' => true,
                'normal' => [
                    'hex' => '#275cf6',
                    'rgb' => array(
                        'r' => '39',
                        'g' => '92',
                        'b' => '246',
                        'a' => '1',
                    )
                ],
                'hover'  => [
                    'hex' => '#1949d4',
                    'rgb' => [
                        'r' => '25',
                        'g' => '73',
                        'b' => '212',
                        'a' => '1',
                    ]
                ],
            ],
            'blockSingleItemButtonTextColor'   => [
                'enable' => true,
                'normal' => [
                    'hex' => '#fff',
                ],
                'hover'  => '',
            ],
            'blockSingleItemButtonMargin'      => [
                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',
                'tabletTop'     => '',
                'tabletRight'   => '',
                'tabletBottom'  => '',
                'tabletLeft'    => '',
                'mobileTop'     => '',
                'mobileRight'   => '',
                'mobileBottom'  => '',
                'mobileLeft'    => '',
            ],
            'blockSingleItemButtonPadding'     => [
                'type'          => 'px',
                'desktopTop'    => '10',
                'desktopRight'  => '15',
                'desktopBottom' => '10',
                'desktopLeft'   => '15',
                'tabletTop'     => '10',
                'tabletRight'   => '15',
                'tabletBottom'  => '10',
                'tabletLeft'    => '15',
                'mobileTop'     => '10',
                'mobileRight'   => '15',
                'mobileBottom'  => '10',
                'mobileLeft'    => '15',
            ],
            'blockSingleItemButtonIconOptions' => [

                'position' => 'hide',
                'size'     => '',
            ],
            'blockSingleItemButtonIconMargin'  => [
                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',
                'tabletTop'     => '',
                'tabletRight'   => '',
                'tabletBottom'  => '',
                'tabletLeft'    => '',
                'mobileTop'     => '',
                'mobileRight'   => '',
                'mobileBottom'  => '',
                'mobileLeft'    => '',
            ],
            'blockSingleItemButtonIconPadding' => [
                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',
                'tabletTop'     => '',
                'tabletRight'   => '',
                'tabletBottom'  => '',
                'tabletLeft'    => '',
                'mobileTop'     => '',
                'mobileRight'   => '',
                'mobileBottom'  => '',
                'mobileLeft'    => '',
            ],
            'blockSingleItemButtonBorder'      => [
                'borderStyle'        => '',
                'borderTop'          => '',
                'borderRight'        => '',
                'borderBottom'       => '',
                'borderLeft'         => '',
                'borderColorNormal'  => '',
                'borderColorHover'   => '',
                'borderRadiusType'   => 'px',
                'borderRadiusTop'    => '3',
                'borderRadiusRight'  => '3',
                'borderRadiusBottom' => '3',
                'borderRadiusLeft'   => '3',
            ],
            'blockSingleItemButtonBoxShadow'   => [
                'boxShadowColor'    => '',
                'boxShadowX'        => '',
                'boxShadowY'        => '',
                'boxShadowBlur'     => '',
                'boxShadowSpread'   => '',
                'boxShadowPosition' => '',
            ],
            'blockSingleItemButtonTypography'  => [
                'fontType'   => 'system',
                'systemFont' => '',
                'googleFont' => '',
                'customFont' => '',

                'desktopFontSize' => '14',
                'tabletFontSize'  => '14',
                'mobileFontSize'  => '14',

                'fontWeight'     => '',
                'textTransform'  => 'normal',
                'fontStyle'      => '',
                'textDecoration' => '',

                'desktopLineHeight' => '',
                'tabletLineHeight'  => '',
                'mobileLineHeight'  => '',

                'desktopLetterSpacing' => '',
                'tabletLetterSpacing'  => '',
                'mobileLetterSpacing'  => ''
            ],

            /*single item box*/
            'blockSingleItemBoxColor'         => [
                'enable' => true,
                'normal' => '',
                'hover'  => '',
            ],
            'blockSingleItemBoxBorder'        => [
                'borderStyle'        => 'none',
                'borderTop'          => '',
                'borderRight'        => '',
                'borderBottom'       => '',
                'borderLeft'         => '',
                'borderColorNormal'  => '',
                'borderColorHover'   => '',
                'borderRadiusType'   => 'px',
                'borderRadiusTop'    => '',
                'borderRadiusRight'  => '',
                'borderRadiusBottom' => '',
                'borderRadiusLeft'   => '',
            ],
            'blockSingleItemBoxShadowOptions' => [
                'boxShadowColor'    => '',
                'boxShadowX'        => '',
                'boxShadowY'        => '',
                'boxShadowBlur'     => '',
                'boxShadowSpread'   => '',
                'boxShadowPosition' => '',
            ],
            'blockSingleItemBoxMargin'        => [
                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',
                'tabletTop'     => '',
                'tabletRight'   => '',
                'tabletBottom'  => '',
                'tabletLeft'    => '',
                'mobileTop'     => '',
                'mobileRight'   => '',
                'mobileBottom'  => '',
                'mobileLeft'    => '',
            ],
            'blockSingleItemBoxPadding'       => [
                'type'          => 'px',
                'desktopTop'    => '',
                'desktopRight'  => '',
                'desktopBottom' => '',
                'desktopLeft'   => '',
                'tabletTop'     => '',
                'tabletRight'   => '',
                'tabletBottom'  => '',
                'tabletLeft'    => '',
                'mobileTop'     => '',
                'mobileRight'   => '',
                'mobileBottom'  => '',
                'mobileLeft'    => '',
            ],
        ];

        $attr_collection = array_merge_recursive($attr, $gutentor_repeater_attr_default_val);
        return $attr_collection;
    }
}
add_filter('gutentor_common_attr_default_val','gutentor_add_repeater_single_item_attr');