import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	useSetting,
	ColorPaletteControl,
} from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	ComboboxControl,
	ToggleControl,
	TextControl,
	Disabled,
	__experimentalToolsPanel as ToolsPanel,
	__experimentalToolsPanelItem as ToolsPanelItem,
	__experimentalUnitControl as UnitControl,
	BorderControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const {
		columns,
		gap,
		tagSlug,
		maxItems,
		heading,
		showHeading,
		itemBackground,
		itemBorderColor,
		itemBorderWidth,
		itemBorderRadius,
		itemPadding,
	} = attributes;
	const blockProps = useBlockProps();
	const colors = useSetting( 'color.palette' ) || [];
	const tags = useSelect( ( select ) =>
		select( coreStore ).getEntityRecords( 'taxonomy', 'post_tag', {
			per_page: 100,
			hide_empty: false,
		} )
	);
	const tagOptions = ( tags || [] ).map( ( t ) => ( {
		value: t.slug,
		label: `${ t.name } (${ t.slug })`,
	} ) );

	const borderValue = {
		color: itemBorderColor || undefined,
		width: itemBorderWidth || undefined,
	};

	const resetAll = () => {
		setAttributes( {
			itemBackground: '',
			itemBorderColor: '',
			itemBorderWidth: '0px',
			itemBorderRadius: '4px',
			itemPadding: '0px',
		} );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Layout', 'tti-resources' ) }
					initialOpen={ true }
				>
					<RangeControl
						label={ __( 'Columns', 'tti-resources' ) }
						value={ columns }
						onChange={ ( val ) =>
							setAttributes( { columns: val } )
						}
						min={ 1 }
						max={ 6 }
					/>
					<UnitControl
						label={ __( 'Gap', 'tti-resources' ) }
						value={ gap }
						onChange={ ( val ) => setAttributes( { gap: val } ) }
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Content', 'tti-resources' ) }
					initialOpen={ false }
				>
					<ComboboxControl
						label={ __( 'Tag slug', 'tti-resources' ) }
						help={ __(
							'Post tag used to identify featured resources.',
							'tti-resources'
						) }
						value={ tagSlug }
						options={ tagOptions }
						onChange={ ( val ) =>
							setAttributes( { tagSlug: val || '' } )
						}
					/>
					<RangeControl
						label={ __( 'Max items', 'tti-resources' ) }
						help={ __(
							'-1 shows all matching resources.',
							'tti-resources'
						) }
						value={ maxItems }
						onChange={ ( val ) =>
							setAttributes( { maxItems: val } )
						}
						min={ -1 }
						max={ 24 }
					/>
					<ToggleControl
						label={ __( 'Show heading', 'tti-resources' ) }
						checked={ showHeading }
						onChange={ ( val ) =>
							setAttributes( { showHeading: val } )
						}
					/>
					{ showHeading && (
						<TextControl
							label={ __( 'Heading text', 'tti-resources' ) }
							value={ heading }
							onChange={ ( val ) =>
								setAttributes( { heading: val } )
							}
						/>
					) }
				</PanelBody>
				<ToolsPanel
					label={ __( 'Card Styling', 'tti-resources' ) }
					resetAll={ resetAll }
				>
					<ToolsPanelItem
						hasValue={ () => !! itemBackground }
						label={ __( 'Background', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemBackground: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Background', 'tti-resources' ) }
							value={ itemBackground }
							onChange={ ( val ) =>
								setAttributes( {
									itemBackground: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! itemBorderColor ||
							( !! itemBorderWidth &&
								itemBorderWidth !== '0px' )
						}
						label={ __( 'Border', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( {
								itemBorderColor: '',
								itemBorderWidth: '0px',
							} )
						}
					>
						<BorderControl
							colors={ colors }
							label={ __( 'Border', 'tti-resources' ) }
							value={ borderValue }
							onChange={ ( val ) =>
								setAttributes( {
									itemBorderColor: val?.color || '',
									itemBorderWidth: val?.width || '0px',
								} )
							}
							withSlider
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! itemBorderRadius &&
							itemBorderRadius !== '4px'
						}
						label={ __( 'Border radius', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemBorderRadius: '4px' } )
						}
					>
						<UnitControl
							label={ __(
								'Border radius',
								'tti-resources'
							) }
							value={ itemBorderRadius }
							onChange={ ( val ) =>
								setAttributes( { itemBorderRadius: val } )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! itemPadding && itemPadding !== '0px'
						}
						label={ __( 'Padding', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { itemPadding: '0px' } )
						}
					>
						<UnitControl
							label={ __( 'Padding', 'tti-resources' ) }
							value={ itemPadding }
							onChange={ ( val ) =>
								setAttributes( { itemPadding: val } )
							}
						/>
					</ToolsPanelItem>
				</ToolsPanel>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block="tti-resources/featured-resources"
						attributes={ attributes }
					/>
				</Disabled>
			</div>
		</>
	);
}
