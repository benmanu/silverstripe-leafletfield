<?php

namespace BenManu\LeafletField;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;
use SilverStripe\Forms\HiddenField;
use SilverStripe\ORM\DataObject;
use SilverStripe\ORM\DataObjectInterface;
use SilverStripe\View\Requirements;

class LeafletField extends FormField
{
    protected $data;

    /**
     * @var array
     * @config
     */
    private static $map_options = [];

    /**
     * @var array
     * @config
     */
    private static $draw_options = [];

    /**
     * @var FormField
     */
    protected $geometryField;

    /**
     * @var array
     */
    protected $options = [];

    /**
     * @var array
     */
    protected $geoJsonlayers = [];

    /**
     * @var array
     */
    protected $geoJsonlayersStyle = [];

    /**
     * @param string $name The name of the field
     * @param string $title The title of the field
     */
    public function __construct($name, $title, DataObject $data)
    {
        $this->data = $data;

        // setup the option defaults
        $this->options = [
            'map' => $this->config()->map_options,
            'draw' => $this->config()->draw_options
        ];

        $this->setupChildren($name);

        parent::__construct($name, $title, $data->$name);
    }

    /**
     * Set up child hidden fields.
     * @param string $name
     * @return FieldList
     */
    public function setupChildren($name)
    {
        $this->geometryField = HiddenField::create(
            $name . '[Geometry]',
            'Geometry',
            $this->data->$name
        )->addExtraClass('leafletfield-geometry');

        $this->children = new FieldList(
            $this->geometryField
        );

        return $this->children;
    }

    public function Field($properties = [])
    {
        // set the html js attributes
        $this->setAttribute('data-map-options', $this->getMapOptionsJS());
        $this->setAttribute('data-draw-options', $this->getDrawOptionsJS());
        $this->setAttribute('data-map-layers', $this->getGeoJsonlayersJS());
        $this->setAttribute('data-map-layers-style', $this->getGeoJsonlayersStyleJS());

        // set the dependencies
        $this->requireDependencies();

        return parent::Field($properties);
    }

    protected function requireDependencies()
    {
        $requirements = [
            'javascript' => [
                '//cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.4/leaflet.js',
                '//cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js',
                'benmanu/silverstripe-leafletfield:client/javascript/LeafletField.js',
            ],
            'css' => [
                '//cdnjs.cloudflare.com/ajax/libs/leaflet/1.3.4/leaflet.css',
                '//cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css',
                'benmanu/silverstripe-leafletfield:client/css/LeafletField.css',
            ],
        ];
        $this->extend('updateRequirements', $requirements);
        foreach ($requirements as $type => $files) {
            foreach ($files as $file) {
                Requirements::$type($file);
            }
        }
    }

    public function setValue($value, $data = null)
    {
        if (is_array($value) && isset($value['Geometry'])) {
            $this->geometryField->setValue($value['Geometry']);
        } elseif (is_string($value)) {
            $this->geometryField->setValue($value);
        }

        return $this;
    }

    public function saveInto(DataObjectInterface $record)
    {
        if ($this->name) {
            $record->setCastedField($this->name, $this->geometryField->dataValue());
        }
    }

    /**
     * @return FieldList
     */
    public function getChildFields()
    {
        return $this->children;
    }

    /**
     * @return string
     */
    public function getGeometry()
    {
        $fieldName = $this->getName();
        return $this->data->$fieldName;
    }

    /**
     * Return the L.map options.
     * @return array
     */
    public function getMapOptions()
    {
        return $this->options['map'];
    }

    /**
     * Return the map options as a json string.
     * @return string
     */
    public function getMapOptionsJS()
    {
        return json_encode($this->getMapOptions());
    }

    /**
     * Set the map options, will override the config defaults.
     * @param array $options
     */
    public function setMapOptions($options = [])
    {
        $this->options['map'] = array_merge($this->options['map'], $options);
    }

    /**
     * Return the L.Control.Draw options.
     * @return array
     */
    public function getDrawOptions()
    {
        return $this->options['draw'];
    }

    /**
     * Return the draw options as a json string.
     * @return string
     */
    public function getDrawOptionsJS()
    {
        return json_encode($this->getDrawOptions());
    }

    /**
     * Return additional geoJsonlayers to display on the map.
     * @return string
     */
    public function getGeoJsonlayersJS()
    {
        return json_encode($this->geoJsonlayers);
    }

    /**
     * Return additional geoJsonlayers style to display on the map.
     * @return string
     */
    public function getGeoJsonlayersStyleJS()
    {
        return json_encode($this->geoJsonlayersStyle);
    }

    /**
     * Set the draw options, will override the config defaults.
     * @param array $options
     */
    public function setDrawOptions($options = [])
    {
        $this->options['draw'] = array_merge($this->options['draw'], $options);
    }

    /**
     * Set the limit of layers that can be added
     * @param int $limit
     */
    public function setLimit($limit)
    {
        if (is_int($limit)) {
            $this->setMapOptions(['layerLimit' => $limit]);
        }
    }

    /**
     * Set the additional geoJson layers (readonly)
     * @param array $geoJsonlayers
     */
    public function setGeoJsonLayers($geoJsonlayers)
    {
        $this->geoJsonlayers = $geoJsonlayers;
    }

    /**
     * Set the additional geoJson layers style (readonly)
     * @param array $geoJsonlayersStyle
     */
    public function setGeoJsonLayersStyle($geoJsonlayersStyle)
    {
        $this->geoJsonlayersStyle = $geoJsonlayersStyle;
    }
}
