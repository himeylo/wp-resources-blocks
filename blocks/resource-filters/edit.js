import { __ } from '@wordpress/i18n';
import {
	useBlockProps,
	InspectorControls,
	useSetting,
	ColorPaletteControl,
} from '@wordpress/block-editor';
import {
	PanelBody,
	ToggleControl,
	TextControl,
	SelectControl,
	Disabled,
	__experimentalToolsPanel as ToolsPanel,
	__experimentalToolsPanelItem as ToolsPanelItem,
	__experimentalUnitControl as UnitControl,
	BorderControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const {
		showTopicFilters,
		showYearFilter,
		showSelectAll,
		topicHeading,
		yearHeading,
		orientation,
		sectionGap,
		buttonBackground,
		buttonTextColor,
		buttonBorderColor,
		buttonBorderWidth,
		buttonBorderRadius,
		buttonSelectedBackground,
		buttonSelectedTextColor,
		headingBorderBottomColor,
		headingBorderBottomWidth,
		headingBorderBottomStyle,
	} = attributes;
	const blockProps = useBlockProps();
	const colors = useSetting( 'color.palette' ) || [];

	const buttonBorderValue = {
		color: buttonBorderColor || undefined,
		width: buttonBorderWidth || undefined,
	};

	const headingBorderValue = {
		color: headingBorderBottomColor || undefined,
		width: headingBorderBottomWidth || undefined,
		style: headingBorderBottomStyle || undefined,
	};

	const resetButtonStyling = () => {
		setAttributes( {
			buttonBackground: '',
			buttonTextColor: '',
			buttonBorderColor: '',
			buttonBorderWidth: '0px',
			buttonBorderRadius: '4px',
			buttonSelectedBackground: '',
			buttonSelectedTextColor: '',
		} );
	};

	const resetHeadingStyling = () => {
		setAttributes( {
			headingBorderBottomColor: '',
			headingBorderBottomWidth: '',
			headingBorderBottomStyle: '',
		} );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Content', 'tti-resources' ) }
					initialOpen={ true }
				>
					<ToggleControl
						label={ __( 'Show topic filters', 'tti-resources' ) }
						checked={ showTopicFilters }
						onChange={ ( val ) =>
							setAttributes( { showTopicFilters: val } )
						}
					/>
					<ToggleControl
						label={ __( 'Show year filter', 'tti-resources' ) }
						checked={ showYearFilter }
						onChange={ ( val ) =>
							setAttributes( { showYearFilter: val } )
						}
					/>
					<ToggleControl
						label={ __(
							'Show select/deselect all',
							'tti-resources'
						) }
						checked={ showSelectAll }
						onChange={ ( val ) =>
							setAttributes( { showSelectAll: val } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Labels', 'tti-resources' ) }
					initialOpen={ false }
				>
					<TextControl
						label={ __( 'Topics heading', 'tti-resources' ) }
						value={ topicHeading }
						onChange={ ( val ) =>
							setAttributes( { topicHeading: val } )
						}
					/>
					<TextControl
						label={ __( 'Year heading', 'tti-resources' ) }
						value={ yearHeading }
						onChange={ ( val ) =>
							setAttributes( { yearHeading: val } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Layout', 'tti-resources' ) }
					initialOpen={ false }
				>
					<SelectControl
						label={ __( 'Orientation', 'tti-resources' ) }
						value={ orientation }
						options={ [
							{
								label: __( 'Vertical', 'tti-resources' ),
								value: 'vertical',
							},
							{
								label: __( 'Horizontal', 'tti-resources' ),
								value: 'horizontal',
							},
						] }
						onChange={ ( val ) =>
							setAttributes( { orientation: val } )
						}
					/>
					<UnitControl
						label={ __( 'Section gap', 'tti-resources' ) }
						help={ __(
							'Space between year slider and topic sections.',
							'tti-resources'
						) }
						value={ sectionGap }
						onChange={ ( val ) =>
							setAttributes( { sectionGap: val } )
						}
					/>
				</PanelBody>
				<ToolsPanel
					label={ __( 'Heading Styling', 'tti-resources' ) }
					resetAll={ resetHeadingStyling }
				>
					<ToolsPanelItem
						hasValue={ () =>
							!! headingBorderBottomColor ||
							!! headingBorderBottomWidth
						}
						label={ __( 'Bottom border', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( {
								headingBorderBottomColor: '',
								headingBorderBottomWidth: '',
								headingBorderBottomStyle: '',
							} )
						}
					>
						<BorderControl
							colors={ colors }
							label={ __(
								'Bottom border',
								'tti-resources'
							) }
							value={ headingBorderValue }
							onChange={ ( val ) =>
								setAttributes( {
									headingBorderBottomColor:
										val?.color || '',
									headingBorderBottomWidth:
										val?.width || '',
									headingBorderBottomStyle:
										val?.style || '',
								} )
							}
							withSlider
						/>
					</ToolsPanelItem>
				</ToolsPanel>
				<ToolsPanel
					label={ __( 'Button Styling', 'tti-resources' ) }
					resetAll={ resetButtonStyling }
				>
					<ToolsPanelItem
						hasValue={ () => !! buttonBackground }
						label={ __( 'Background', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { buttonBackground: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Background', 'tti-resources' ) }
							value={ buttonBackground }
							onChange={ ( val ) =>
								setAttributes( {
									buttonBackground: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! buttonTextColor }
						label={ __( 'Text color', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { buttonTextColor: '' } )
						}
					>
						<ColorPaletteControl
							label={ __( 'Text color', 'tti-resources' ) }
							value={ buttonTextColor }
							onChange={ ( val ) =>
								setAttributes( {
									buttonTextColor: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! buttonBorderColor ||
							( !! buttonBorderWidth &&
								buttonBorderWidth !== '0px' )
						}
						label={ __( 'Border', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( {
								buttonBorderColor: '',
								buttonBorderWidth: '0px',
							} )
						}
					>
						<BorderControl
							colors={ colors }
							label={ __( 'Border', 'tti-resources' ) }
							value={ buttonBorderValue }
							onChange={ ( val ) =>
								setAttributes( {
									buttonBorderColor: val?.color || '',
									buttonBorderWidth: val?.width || '0px',
								} )
							}
							withSlider
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () =>
							!! buttonBorderRadius &&
							buttonBorderRadius !== '4px'
						}
						label={ __( 'Border radius', 'tti-resources' ) }
						onDeselect={ () =>
							setAttributes( { buttonBorderRadius: '4px' } )
						}
					>
						<UnitControl
							label={ __(
								'Border radius',
								'tti-resources'
							) }
							value={ buttonBorderRadius }
							onChange={ ( val ) =>
								setAttributes( { buttonBorderRadius: val } )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! buttonSelectedBackground }
						label={ __(
							'Selected background',
							'tti-resources'
						) }
						onDeselect={ () =>
							setAttributes( {
								buttonSelectedBackground: '',
							} )
						}
					>
						<ColorPaletteControl
							label={ __(
								'Selected background',
								'tti-resources'
							) }
							value={ buttonSelectedBackground }
							onChange={ ( val ) =>
								setAttributes( {
									buttonSelectedBackground: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
					<ToolsPanelItem
						hasValue={ () => !! buttonSelectedTextColor }
						label={ __(
							'Selected text color',
							'tti-resources'
						) }
						onDeselect={ () =>
							setAttributes( {
								buttonSelectedTextColor: '',
							} )
						}
					>
						<ColorPaletteControl
							label={ __(
								'Selected text color',
								'tti-resources'
							) }
							value={ buttonSelectedTextColor }
							onChange={ ( val ) =>
								setAttributes( {
									buttonSelectedTextColor: val || '',
								} )
							}
						/>
					</ToolsPanelItem>
				</ToolsPanel>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block="tti-resources/resource-filters"
						attributes={ attributes }
					/>
				</Disabled>
			</div>
		</>
	);
}
