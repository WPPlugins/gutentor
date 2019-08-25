<?php

/*Attributes*/
require_once GUTENTOR_PATH . 'includes/attributes/attributes.php';


/**
 * Blog Post Attributes Default Value
 * gutentor_blog_post_attr_default_val
 *
 * @since      1.0.0
 * @package    Gutentor
 * @author     Gutentor <info@gutentor.com>
 */
if(!function_exists('gutentor_blog_post_attr_default_val')) {

    function gutentor_blog_post_attr_default_val() {
        $blog_attr = [
            'blockID'             => '',
            'timestamp'           => 0,
            'blockBlogStyle'      => 'blog-grid',
            'blockBlogTemplate'   => 'blog-template1',
            'column'              => [

                'desktop' => 'grid-md-4',
                'tablet'  => 'grid-sm-4',
                'mobile'  => 'grid-12',
            ],
            'postsToShow'         => 6,
            'entryMetaFontSize'   => 14,
            'order'               => 'desc',
            'orderBy'             => 'date',
            'categories'          => '',
            'enablePostImage'     => true,
            'enablePostTitle'     => true,
            'enablePostAuthor'    => true,
            'enablePostDate'      => true,
            'enablePostCategory'  => true,
            'enablePostExcerpt'   => true,
            'excerptLength'       => 100,
            'enableButton'        => true,
            'gutentorBlogPostImageLink' => false,
            'gutentorBlogPostImageLinkNewTab' => false,
            'buttonIcon'          => [
                'label' => 'fa-book',
                'value' => 'fas fa-book',
                'code'  => 'f108'
            ],
            'buttonText'          => __('Read More'),
            'titleTag'            => 'h3',
            'itemMarginPadding'   => [
                'margin'  => [
                    'type'    => 'px',
                    'desktop' => [
                        'top'    => '15',
                        'right'  => '0',
                        'bottom' => '15',
                        'left'   => '0',
                    ],
                    'tablet'  => [
                        'top'    => '15',
                        'right'  => '0',
                        'bottom' => '15',
                        'left'   => '0',
                    ],
                    'mobile'  => [
                        'top'    => '15',
                        'right'  => '0',
                        'bottom' => '15',
                        'left'   => '0',
                    ],
                ],
                'padding' => [
                    'type'    => 'px',
                    'desktop' => [
                        'top'    => '0',
                        'right'  => '15',
                        'bottom' => '0',
                        'left'   => '15',
                    ],
                    'tablet'  => [
                        'top'    => '0',
                        'right'  => '15',
                        'bottom' => '0',
                        'left'   => '15',
                    ],
                    'mobile'  => [
                        'top'    => '0',
                        'right'  => '15',
                        'bottom' => '0',
                        'left'   => '15',
                    ],
                ]
            ],
            'imageDisplayOptions' => 'normal-image',
            'bgImageOptions'      => [
                'backgroundImage'      => '',
                'height'               => [
                    'desktop' => 50,
                    'tablet'  => 50,
                    'mobile'  => 50
                ],
                'backgroundSize'       => '',
                'backgroundPosition'   => '',
                'backgroundRepeat'     => '',
                'backgroundAttachment' => '',
            ],
            'imageBorder'         => [
                'borderStyle'        => 'none',
                'borderTop'          => '',
                'borderRight'        => '',
                'borderBottom'       => '',
                'borderLeft'         => '',
                'borderColor'        => '',
                'borderRadiusType'   => 'px',
                'borderRadiusTop'    => '',
                'borderRadiusRight'  => '',
                'borderRadiusBottom' => '',
                'borderRadiusLeft'   => ''
            ],
            'imageOverlayColor'   => [

                'enable' => false,
                'normal' => '',
                'hover'  => '',

            ],
            'titleColor'          => [

                'enable' => false,
                'normal' => '',
                'hover'  => '',

            ],
            'titleTypography'     => [

                'fontType'       => '',
                'systemFont'     => '',
                'googleFont'     => '',
                'customFont'     => '',
                'fontSize'       => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],
                'fontWeight'     => '',
                'textTransform'  => '',
                'fontStyle'      => '',
                'textDecoration' => '',
                'lineHeight'     => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],
                'letterSpacing'  => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],

            ],
            'contentColor'        => [

                'enable' => false,
                'normal' => '',
                'hover'  => '',
            ],
            'entryMetaColor'      => [
                'enable' => false,
                'normal' => '',
                'hover'  => '',
            ],
            'contentTypography'   => [

                'fontType'       => '',
                'systemFont'     => '',
                'googleFont'     => '',
                'customFont'     => '',
                'fontSize'       => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],
                'fontWeight'     => '',
                'textTransform'  => '',
                'fontStyle'      => '',
                'textDecoration' => '',
                'lineHeight'     => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],
                'letterSpacing'  => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],

            ],
            'itemButtonOptions'   => [

                'bgColor'          => [
                    'enable ' => false,
                    'normal'  => [
                        'rgb' => [
                            'r' => '39',
                            'g' => '92',
                            'b' => '246',
                            'a' => '1',
                        ],
                        'hex' => '#275cf6',
                    ],
                    'hover'   => [
                        'rgb' => [
                            'r' => '25',
                            'g' => '73',
                            'b' => '212',
                            'a' => '1',
                        ],
                        'hex' => '#1949d4',
                    ],
                ],
                'buttonMargin'     => [
                    'type'   => 'px',
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                ],
                'buttonPadding'    => [
                    'type'   => 'px',
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                ],
                'iconPosition'     => 'before',
                'iconSize'         => '',
                'iconMargin'       => [
                    'type'   => 'px',
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                ],
                'iconPadding'      => [
                    'type'   => 'px',
                    'top'    => '',
                    'right'  => '',
                    'bottom' => '',
                    'left'   => '',
                ],
                'textColor'        => [
                    'enable ' => false,
                    'normal'  => '',
                    'hover'   => '',
                ],
                'fontSize'         => '',
                'buttonBoxOptions' => [
                    'borderStyle'        => 'none',
                    'borderTop'          => '',
                    'borderRight'        => '',
                    'borderBottom'       => '',
                    'borderLeft'         => '',
                    'borderColor'        => [
                        'normal' => '',
                        'hover'  => '',
                    ],
                    'borderRadiusType'   => 'px',
                    'borderRadiusTop'    => '',
                    'borderRadiusRight'  => '',
                    'borderRadiusBottom' => '',
                    'borderRadiusLeft'   => '',
                    'boxShadowColor'     => '',
                    'boxShadowX'         => '',
                    'boxShadowY'         => '',
                    'boxShadowBlur'      => '',
                    'boxShadowSpread'    => '',
                    'boxShadowPosition'  => '',
                ],

            ],
            'buttonTypography'    => [

                'fontType'       => 'system',
                'systemFont'     => '',
                'googleFont'     => '',
                'customFont'     => '',
                'fontSize'       => [
                    'desktop' => '14',
                    'tablet'  => '14',
                    'mobile'  => '14',
                ],
                'fontWeight'     => '',
                'textTransform'  => 'uppercase',
                'fontStyle'      => '',
                'textDecoration' => '',
                'lineHeight'     => [
                    'desktop' => '',
                    'tablet'  => '',
                    'mobile'  => '',
                ],
                'letterSpacing'  => [
                    'desktop' => '4',
                    'tablet'  => '',
                    'mobile'  => '',
                ],
            ],

        ];
        $blog_attr = apply_filters('gutentor_blog_post_attr_default_val',$blog_attr);
        return $blog_attr;
    }
}

/**
 * Blog Post Attr
 *
 * @since      1.0.0
 * @package    Gutentor
 * @author     Gutentor <info@gutentor.com>
 */
$blog_post_attr = array(
    'blockID'                   => array(
        'type'    => 'string',
        'default' => ''
    ),
    'timestamp'                 => array(
        'type'    => 'number',
        'default' => 0
    ),
    'gutentorBlockName' => array(
        'type'    => 'string',
    ),
    'blockBlogTemplate'                  => array(
        'type'    => "string",
        'default' => "blog-template1"
    ),
    'blockBlogStyle'                  => array(
        'type'    => "string",
        'default' => "blog-grid"
    ),
    'column'                    => array(
        'type'    => "object",
        'default' => array(
            'desktop' => 'grid-md-4',
            'tablet'  => 'grid-sm-4',
            'mobile'  => 'grid-12',
        )
    ),
    'postsToShow'               => array(
        'type'    => 'number',
        'default' => 6
    ),
    'entryMetaFontSize'               => array(
        'type'    => 'number',
        'default' => 14
    ),
    'order'                     => array(
        'type'    => 'string',
        'default' => 'desc',
    ),
    'orderBy'                   => array(
        'type'    => 'string',
        'default' => 'date',
    ),
    'categories'                => array(
        'type'    => 'number',
        'default' => '',
    ),
    'gutentorBlogPostImageLink'=> array(
        'type'    => 'boolean',
        'default'    => false,
    ),
    'gutentorBlogPostImageLinkNewTab'=> array(
        'type'    => 'boolean',
        'default'    => false,
    ),
    'enablePostImage'           => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'enablePostTitle'           => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'enablePostAuthor'          => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'enablePostDate'            => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'enablePostCategory'            => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'enablePostExcerpt'         => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'excerptLength'         => array(
        'type'    => 'number',
        'default' => 100
    ),
    'enableButton'              => array(
        'type'    => 'boolean',
        'default' => true
    ),
    'buttonIcon'                => array(
        'type'    => 'object',
        'default' => array(
	        'label' => 'fa-book',
	        'value' => 'fas fa-book',
	        'code'  => 'f108'
        )
    ),
    'buttonText'                => array(
        'type'    => 'string',
        'default' => __('Read More')
    ),
    'titleTag'                  => array(
        'type'    => 'string',
        'default' => 'h3'
    ),
    'itemMarginPadding'         => array(
        'type'    => "object",
        'default' => array(
            'margin'  => array(
                'type'    => 'px',
                'desktop' => array(
                    'top'    => '15',
                    'right'  => '0',
                    'bottom' => '15',
                    'left'   => '0',
                ),
                'tablet'  => array(
                    'top'    => '15',
                    'right'  => '0',
                    'bottom' => '15',
                    'left'   => '0',
                ),
                'mobile'  => array(
                    'top'    => '15',
                    'right'  => '0',
                    'bottom' => '15',
                    'left'   => '0',
                ),
            ),
            'padding' => array(
                'type'    => 'px',
                'desktop' => array(
                    'top'    => '0',
                    'right'  => '15',
                    'bottom' => '0',
                    'left'   => '15',
                ),
                'tablet'  => array(
                    'top'    => '0',
                    'right'  => '15',
                    'bottom' => '0',
                    'left'   => '15',
                ),
                'mobile'  => array(
                    'top'    => '0',
                    'right'  => '15',
                    'bottom' => '0',
                    'left'   => '15',
                ),
            )
        ),
    ),
    'imageDisplayOptions'       => array(
        'type'    => 'string',
        'default' => 'normal-image'
    ),
    'bgImageOptions'            => array(
        'type'    => "object",
        'default' => array(
            'backgroundImage'      => '',
            'height'               => array(
                'desktop' => 50,
                'tablet'  => 50,
                'mobile'  => 50
            ),
            'backgroundSize'       => '',
            'backgroundPosition'   => '',
            'backgroundRepeat'     => '',
            'backgroundAttachment' => '',
        )
    ),
    'imageBorder'               => array(
        'type'    => "object",
        'default' => array(
            'borderStyle'        => 'none',
            'borderTop'          => '',
            'borderRight'        => '',
            'borderBottom'       => '',
            'borderLeft'         => '',
            'borderColor'        => '',
            'borderRadiusType'   => 'px',
            'borderRadiusTop'    => '',
            'borderRadiusRight'  => '',
            'borderRadiusBottom' => '',
            'borderRadiusLeft'   => ''
        )
    ),
    'imageOverlayColor'         => array(
        'type'    => "object",
        'default' => array(
            'enable' => false,
            'normal' => '',
            'hover'  => '',
        )
    ),
    'titleColor'                => array(
        'type'    => "object",
        'default' => array(
            'enable' => false,
            'normal' => '',
            'hover'  => '',
        )
    ),
    'titleTypography'           => array(
        'type'    => 'object',
        'default' => array(
            'fontType'       => '',
            'systemFont'     => '',
            'googleFont'     => '',
            'customFont'     => '',
            'fontSize'       => array(
                'desktop' => '',
                'tablet'  => '',
                'mobile'  => '',
            ),
            'fontWeight'     => '',
            'textTransform'  => '',
            'fontStyle'      => '',
            'textDecoration' => '',
            'lineHeight'     => array(
                'desktop' => '',
                'tablet'  => '',
                'mobile'  => '',
            ),
            'letterSpacing'  => array(
                'desktop' => '',
                'tablet'  => '',
                'mobile'  => '',
            ),
        )
    ),
    'contentColor'              => array(
        'type'    => "object",
        'default' => array(
            'enable' => false,
            'normal' => '',
            'hover'  => '',
        )
    ),
    'entryMetaColor'              => array(
        'type'    => "object",
        'default' => array(
            'enable' => false,
            'normal' => '',
            'hover'  => '',
        )
    ),
    'contentTypography'         => array(
        'type'    => 'object',
        'default' => array(
            'fontType'       => '',
            'systemFont'     => '',
            'googleFont'     => '',
            'customFont'     => '',
            'fontSize'       => array(
                'desktop' => '',
                'tablet'  => '',
                'mobile'  => '',
            ),
            'fontWeight'     => '',
            'textTransform'  => '',
            'fontStyle'      => '',
            'textDecoration' => '',
            'lineHeight'     => array(
                'desktop' => '',
                'tablet'  => '',
                'mobile'  => '',
            ),
            'letterSpacing'  => array(
                'desktop' => '',
                'tablet'  => '',
                'mobile'  => '',
            ),
        )
    ),
    'itemButtonOptions'         => array(
        'type'    => 'object',
        'default' => array(
            'bgColor'          => array(
                'enable ' => false,
                'normal'  => array(
                    'rgb' => array(
                        'r'=>'39',
                        'g'=>'92',
                        'b'=>'246',
                        'a'=>'1',
                    ),
                    'hex'=>'#275cf6',
                ),
                'hover'   => array(
                    'rgb' => array(
                        'r'=>'25',
                        'g'=>'73',
                        'b'=>'212',
                        'a'=>'1',
                    ),
                    'hex'=>'#1949d4',
                ),
            ),
            'buttonMargin'     => array(
                'type'   => 'px',
                'top'    => '',
                'right'  => '',
                'bottom' => '',
                'left'   => '',
            ),
            'buttonPadding'    => array(
                'type'   => 'px',
                'top'    => '',
                'right'  => '',
                'bottom' => '',
                'left'   => '',
            ),
            'iconPosition'     => 'before',
            'iconSize'         => '',
            'iconMargin'       => array(
                'type'   => 'px',
                'top'    => '',
                'right'  => '',
                'bottom' => '',
                'left'   => '',
            ),
            'iconPadding'      => array(
                'type'   => 'px',
                'top'    => '',
                'right'  => '',
                'bottom' => '',
                'left'   => '',
            ),
            'textColor'        => array(
                'enable ' => false,
                'normal'  => '',
                'hover'   => '',
            ),
            'fontSize'         => '',
            'buttonBoxOptions' => array(
                'borderStyle'        => 'none',
                'borderTop'          => '',
                'borderRight'        => '',
                'borderBottom'       => '',
                'borderLeft'         => '',
                'borderColor'        => array(
                    'normal' => '',
                    'hover'  => '',
                ),
                'borderRadiusType'   => 'px',
                'borderRadiusTop'    => '',
                'borderRadiusRight'  => '',
                'borderRadiusBottom' => '',
                'borderRadiusLeft'   => '',
                'boxShadowColor'     => '',
                'boxShadowX'         => '',
                'boxShadowY'         => '',
                'boxShadowBlur'      => '',
                'boxShadowSpread'    => '',
                'boxShadowPosition'  => '',
            ),
        )
    ),
    'buttonTypography' => array(
        'type'    => 'object',
        'default' => array(
            'fontType'       => 'system',
            'systemFont'     => '',
            'googleFont'     => '',
            'customFont'     => '',
            'fontSize'       => array(
                'desktop' => '14',
                'tablet'  => '14',
                'mobile'  => '14',
            ),
            'fontWeight'     => '',
            'textTransform'  => 'uppercase',
            'fontStyle'      => '',
            'textDecoration' => '',
            'lineHeight'     => array(
                'desktop' => '',
                'tablet'      => '',
                'mobile'      => '',
            ),
            'letterSpacing'  => array(
                'desktop' => '4',
                'tablet'  => '',
                'mobile'  => '',
            ),
        )
    ),
);
$blog_post_attr = array_merge_recursive($blog_post_attr, $gutentor_repeater_attr_data);

/**
 * Register: Blog Post
 *
 * Display Blog Post with advanced controls
 *
 * @link https://wordpress.org/gutenberg/handbook/block-api/
 * @param  {string}   name     Block name.
 * @param  {Object}   settings Block settings.
 * @return {?WPBlock}          The block, if it has been successfully
 *                             registered; otherwise `undefined`.
 */
if(function_exists('register_block_type')){
	register_block_type('gutentor/blog-post', array(
		'render_callback' => 'gutentor_render_block_latest_post',
		'attributes'      => array_merge_recursive($blog_post_attr, $gutentor_attr_data),
	));
}

/**
 * Blog Dynamic Css
 * gutentor_blog_post_style
 *
 * @since    1.0.0
 * @access   public
 *
 * @param string $data
 * @param string $attributes
 * @return array | boolean
 */
if (!function_exists('gutentor_blog_post_style')) {

    function gutentor_blog_post_style($data,$attributes) {

        if($attributes['gutentorBlockName']  != 'gutentor/blog-post'){
            return $data;
        }

        $blog_default_val = gutentor_blog_post_attr_default_val();
        $attributes       = wp_parse_args($attributes, $blog_default_val);
        $local_dynamic_css            = array();
        $local_dynamic_css['all']     = '';
        $local_dynamic_css['tablet']  = '';
        $local_dynamic_css['desktop'] = '';

        $meta_color_enable        = isset($attributes['entryMetaColor']) && $attributes['entryMetaColor']['enable'] ? $attributes['entryMetaColor']['enable'] : '';
        $local_dynamic_css['all'] .= '#section-' . $attributes['blockID'] . ' .entry-meta div,
        #section-' . $attributes['blockID'] . ' .entry-meta div a{
             ' . gutentor_generate_css('color', ($meta_color_enable && $attributes['entryMetaColor']['normal']) ? $attributes['entryMetaColor']['normal']['hex'] : null) . '
             ' . gutentor_generate_css('font-size', ($attributes['entryMetaFontSize']) ? $attributes['entryMetaFontSize'].'px'  : null) . '

        }';
        $local_dynamic_css['all'] .= '#section-' . $attributes['blockID'] . ' .entry-meta div:hover,
        #section-' . $attributes['blockID'] . ' .entry-meta div a:hover{
           ' . gutentor_generate_css('color', ($meta_color_enable && $attributes['entryMetaColor']['hover']) ? $attributes['entryMetaColor']['hover']['hex'] : null) . '
        }';

        /*Image overlay css*/
        $local_dynamic_css['all'] .= '#section-' . $attributes['blockID'] . ' .gutentor-single-item .gutentor-single-item-image-box .overlay{
           ' . gutentor_generate_css('color', ($meta_color_enable && $attributes['entryMetaColor']['hover']) ? $attributes['entryMetaColor']['hover']['hex'] : null) . '
        }';
        if ($attributes['enablePostImage']) {

            if ('bg-image' === $attributes['imageDisplayOptions']) {
                $local_dynamic_css['all'] .= '#section-' . $attributes['blockID'] . ' .gutentor-single-item .gutentor-bg-image{
                    '.gutentor_border_css($attributes['imageBorder']) . '
                    '.gutentor_background_image_options($attributes['bgImageOptions']).'
                }';
            }
            else {
                $local_dynamic_css['all'] .= '#section-' . $attributes['blockID'] . ' .gutentor-single-item .gutentor-thumb-image{
                   '.gutentor_border_css($attributes['imageBorder']) . '
                }';
            }
            $local_dynamic_css['tablet'] .= '#section-' . $attributes['blockID'] . '.gutentor-single-item .gutentor-bg-image{
              ' . gutentor_background_responsive_height($attributes['bgImageOptions'],'tablet') . '
            }';
            $local_dynamic_css['desktop'] .= '#section-' . $attributes['blockID'] . '.gutentor-single-item .gutentor-bg-image{
              ' . gutentor_background_responsive_height($attributes['bgImageOptions'],'desktop') . '
            }';
        }

        $output = array_merge_recursive($data, $local_dynamic_css);
        return $output;
    }
}
add_filter('gutentor_dynamic_css','gutentor_blog_post_style',20,2);

/**
 * Render Blog Post Data
 * gutentor_render_block_latest_post
 *
 * @since    1.0.0
 * @access   public
 *
 * @param string $attributes
 * @param string $content
 * @return string
 */
if (!function_exists('gutentor_render_block_latest_post')) {

    function gutentor_render_block_latest_post($attributes, $content) {

        $blockID = isset($attributes['blockID']) ? $attributes['blockID'] : '';
        $output = '';
        // the query
        $args      = array(
            'posts_per_page'      => $attributes['postsToShow'],
            'orderby'             => $attributes['orderBy'],
            'order'               => $attributes['order'],
            'ignore_sticky_posts' => 1
        );

        $tag = $attributes['blockSectionHtmlTag'] ? $attributes['blockSectionHtmlTag'] : 'section';
        $template = $attributes['blockBlogTemplate'] ? $attributes['blockBlogTemplate'] : '';
        $align = isset($attributes['align']) ? 'align'.$attributes['align'] : '';
        $blockComponentAnimation = isset($attributes['blockComponentAnimation']) ? $attributes['blockComponentAnimation'] : '';
        $blockItemsWrapAnimation = isset($attributes['blockItemsWrapAnimation']) ? $attributes['blockItemsWrapAnimation'] : '';

        $the_query = new WP_Query($args);

        if ($the_query->have_posts()) :
            $output  .= '<'.$tag.' class="'.apply_filters('gutentor_edit_section_class', 'gutentor-section gutentor-blog-post-wrapper '.gutentor_concat_space($template,$align).'', $attributes).'" id="section-' . esc_attr($blockID) . '" '.GutentorAnimationOptionsDataAttr($blockComponentAnimation).'>' . "\n";
            $output .= apply_filters( 'gutentor_save_before_container', '', $attributes );
            $output .= '<div class="grid-container">';
            $output .= apply_filters('gutentor_save_before_block_items', '', $attributes);
            $output .= "<div class='". apply_filters('gutentor_save_grid_item_wrap_class', 'gutentor-grid-item-wrap' , $attributes) . " 
                    ' ".apply_filters( 'gutentor_save_grid_item_wrap_attr','', $attributes  )." ".GutentorAnimationOptionsDataAttr($blockItemsWrapAnimation).">";
            $output .= "<div class='"
                    . apply_filters('gutentor_save_grid_row_class', 'grid-row ' , $attributes) . " 
                    ' ".apply_filters( 'gutentor_save_grid_row_attr','', $attributes  ).">";
            while ($the_query->have_posts()) : $the_query->the_post();
                $thumb_class = has_post_thumbnail() ? 'gutentor-post-has-thumb' : 'gutentor-post-no-thumb';
                $output      .= "<article class='"
                    . apply_filters('gutentor_save_grid_column_class', $thumb_class , $attributes) . " 
                    '>";
                $output .= '<div class="gutentor-single-item">';
                $output .= apply_filters('gutentor_save_blog_post_block_template_data', '',get_post(), $attributes);
                $output .= "</div>";/*.gutentor-single-item*/
                $output .= "</article>";/*.article*/
            endwhile;
            $output .= "</div>";/*.grid-row*/
            $output .= "</div>";/*.grid-row-item-wrap*/
            $output .= apply_filters('gutentor_save_after_block_items', '', $attributes);
            $output .= "</div>";/*.grid-container*/
            $output .= apply_filters( 'gutentor_save_after_container', '', $attributes );
            $output .= '</'.$tag.'>';/*.gutentor-blog-post-wrapper*/
        endif;

        // Restore original Post Data
        wp_reset_postdata();
        return $output;
    }
}
