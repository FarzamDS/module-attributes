/**
 * AddProductAttribute.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\Attributes\Setup\Patch\Data;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Eav\Model\Config;
use Magento\Framework\Setup\Patch\DataPatchInterface;

    /**
     * AddProductAttribute class
     * @implements DataPatchInterface
     */
class AddProductAttribute implements DataPatchInterface
{
    public $attributeSetType = []; // Set variable value
    private $moduleDataSetup;
    private $eavSetupFactory;
    private $attributeSetFactory;
    private $eavConfig;
    
        /**
         * __construct method
         *
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param EavSetupFactory $eavSetupFactory
         * @param AttributeSetFactory $attributeSetFactory
         * @param Config $eavConfig
         * @return void
         */
public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory,
        AttributeSetFactory $attributeSetFactory,
        Config $eavConfig
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
        $this->eavConfig = $eavConfig;
    }
    
        /**
         * getDependencies method
         * @return void
         */
public static function getDependencies()
    {
        return [];
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]); // Set variable value
        $groupName = 'SHOP'; // Set variable value
        $entityTypeId = $eavSetup->getEntityTypeId('catalog_product'); // Set variable value
        $attributeSetId = $eavSetup->getDefaultAttributeSetId($entityTypeId); // Set variable value
        $eavSetup->addAttributeGroup($entityTypeId, $attributeSetId, $groupName, 30);
        $eavSetup->addAttribute(
            Product::ENTITY,
            'manufacturer_part_number',
            [
                'type' => 'varchar',
                'label' => 'MANUFACTURER PART NUMBER',
                'input' => 'text',
                'default' => '',
                'global' => Attribute::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 100,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false,
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'manufacturer_part_number',
            200
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'manufacturer_name',
            [
                'type' => 'int',
                'label' => 'MANUFACTURER NAME',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 105,
                'searchable' => true,
                'comparable' => true,
                'filterable' => true,
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'manufacturer_name',
            201
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'package_description',
            [
                'type' => 'varchar',
                'label' => 'PACKAGE_DESCRIPTION',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 106,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'package_description',
            202
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'manufacturer_id',
            [
                'type' => 'int',
                'label' => 'MANUFACTURER ID',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 107,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'manufacturer_id',
            203
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'upc',
            [
                'type' => 'varchar',
                'label' => 'UPC',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 108,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'upc',
            204
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'coo',
            [
                'type' => 'varchar',
                'label' => 'COO',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 109,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'coo',
            205
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'length',
            [
                'type' => 'int',
                'label' => 'LENGTH',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 110,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'length',
            206
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'length_uom',
            [
                'type' => 'int',
                'label' => 'LENGTH UOM',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 111,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'length_uom',
            207
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'height',
            [
                'type' => 'int',
                'label' => 'HEIGHT',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 112,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'height',
            208
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'height_uom',
            [
                'type' => 'int',
                'label' => 'HEIGHT UOM',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 113,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'height_uom',
            209
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'width',
            [
                'type' => 'int',
                'label' => 'WIDTH',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 114,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'width',
            210
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'width_uom',
            [
                'type' => 'int',
                'label' => 'WIDTH UOM',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 115,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'width_uom',
            211
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'volume',
            [
                'type' => 'int',
                'label' => 'VOLUME',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 116,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'volume',
            213
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'volume_uom',
            [
                'type' => 'int',
                'label' => 'VOLUME UOM',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 117,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'volume_uom',
            214
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'part_number_keywords',
            [
                'type' => 'varchar',
                'label' => 'PART NUMBER KEYWORDS',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 118,
                'searchable' => false,
                'comparable' => false,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'part_number_keywords',
            215
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'standard_approvals',
            [
                'type' => 'varchar',
                'label' => 'Standard/Approvals',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 119,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'standard_approvals',
            216
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'application',
            [
                'type' => 'varchar',
                'label' => 'APPLICATION',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 120,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'application',
            217
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'includes',
            [
                'type' => 'varchar',
                'label' => 'INCLUDES',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 121,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'includes',
            218
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'warranty',
            [
                'type' => 'varchar',
                'label' => 'WARRANTY',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 122,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'warranty',
            219
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'series',
            [
                'type' => 'int',
                'label' => 'Series',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 123,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'series',
            220
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'suitable_for_use_with',
            [
                'type' => 'int',
                'label' => 'Suitable For Use With',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 124,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'suitable_for_use_with',
            221
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'heating_capacity',
            [
                'type' => 'int',
                'label' => 'Heating Capacity',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 125,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'heating_capacity',
            224
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'gas_type',
            [
                'type' => 'int',
                'label' => 'Gas Type',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 126,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'gas_type',
            225
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'fuel_type',
            [
                'type' => 'int',
                'label' => 'Fuel Type',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 127,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'fuel_type',
            226
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'containersize',
            [
                'type' => 'int',
                'label' => 'ContainerSize',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 128,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'containersize',
            227
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'containertype',
            [
                'type' => 'int',
                'label' => 'ContainerType',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 129,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'containertype',
            228
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'ibr_rating',
            [
                'type' => 'int',
                'label' => 'Net IBR Rating',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 130,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'ibr_rating',
            230
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'input_capacity',
            [
                'type' => 'int',
                'label' => 'Input Capacity',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 131,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'input_capacity',
            231
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'gas_connection',
            [
                'type' => 'int',
                'label' => 'Gas Connection',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 132,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'gas_connection',
            232
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'ignition_type', 
            [
                'type' => 'int',
                'label' => 'Ignition Type',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 133,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'ignition_type',
            233
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'connection_type',
            [
                'type' => 'int',
                'label' => 'Connection Type',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 134,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'connection_type',
            234
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'form',
            [
                'type' => 'varchar',
                'label' => 'Form',
                'input' => 'text',
                'default' => '',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 135,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'form',
            235
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'vent_type',
            [
                'type' => 'int',
                'label' => 'Vent Type',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 136,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'vent_type',
            236
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'fitting_system_compatibility',
            [
                'type' => 'int',
                'label' => 'Fitting System Compatibility',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 137,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'fitting_system_compatibility',
            237
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'vent_size',
            [
                'type' => 'int',
                'label' => 'Vent Size',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 138,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'vent_size',
            238
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'doe_heating_capacity',
            [
                'type' => 'int',
                'label' => 'DOE Heating Capacity',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 139,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'doe_heating_capacity',
            239
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'odor_scent', 
            [
                'type' => 'int',
                'label' => 'Odor/Scent',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 140,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'odor_scent',
            240
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'condensing_non_condensing', 
            [
                'type' => 'int',
                'label' => 'Condensing/Non condensing',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 141,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'condensing_non_condensing',
            241
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'specific_gravity', 
            [
                'type' => 'int',
                'label' => 'Specific Gravity',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 142,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'specific_gravity',
            242
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'dimensions', 
            [
                'type' => 'int',
                'label' => 'Dimensions',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 143,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'dimensions',
            243
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 'afue_rating', [
                'type' => 'varchar',
                'label' => 'AFUE Rating',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 144,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'afue_rating',
            244
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'domestic_import', 
            [
                'type' => 'int',
                'label' => 'Domestic/Import',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 145,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'domestic_import',
            245
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'flow_rate', 
            [
                'type' => 'int',
                'label' => 'Flow Rate',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 146,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'flow_rate',
            246
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'voltage_rating',
            [
                'type' => 'int',
                'label' => 'Voltage Rating',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 147,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'voltage_rating',
            247
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'ph_range',
            [
                'type' => 'int',
                'label' => 'pH Range',
                'input' => 'select',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'required' => false,
                'sort_order' => 148,
                'user_defined' => true,
                'visible_on_front' => true,
                'used_in_product_listing' => true,
                'searchable' => true,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'ph_range',
            248
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'flue_outlet_size',
            [
                'type' => 'int',
                'label' => 'Flue Outlet Size',
                'input' => 'select',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'required' => false,
                'sort_order' => 149,
                'user_defined' => true,
                'visible_on_front' => true,
                'used_in_product_listing' => true,
                'searchable' => true,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'flue_outlet_size',
            249
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'material',
            [
                'type' => 'int',
                'label' => 'Material',
                'input' => 'select',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'required' => false,
                'sort_order' => 150,
                'user_defined' => true,
                'visible_on_front' => true,
                'used_in_product_listing' => true,
                'searchable' => true,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'material',
            250
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'composition',
            [
                'type' => 'varchar',
                'label' => 'Composition',
                'input' => 'text',
                'global' => ScopedAttributeInterface::SCOPE_STORE,
                'visible' => true,
                'required' => false,
                'sort_order' => 151,
                'user_defined' => true,
                'visible_on_front' => true,
                'used_in_product_listing' => true,
                'searchable' => true,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'composition',
            251
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'amperage_rating', 
            [
                'type' => 'int',
                'label' => 'Amperage Rating',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 152,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'amperage_rating',
            252
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'energy_factor', 
            [
                'type' => 'int',
                'label' => 'Energy Factor',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 153,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'energy_factor',
            253
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'heating_element', 
            [
                'type' => 'int',
                'label' => 'Heating Element',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 154,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'heating_element',
            254
        );
        $eavSetup->addAttribute(
            Product::ENTITY, 
            'housing_material', 
            [
                'type' => 'int',
                'label' => 'Housing Material',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 155,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'housing_material',
            255
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'mounting_type',
            [
                'type' => 'int',
                'label' => 'Mounting Type',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 156,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'mounting_type',
            256
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'water_connection',
            [
                'type' => 'int',
                'label' => 'Water Connection',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 157,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'water_connection',
            258
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'pressure_rating',
            [
                'type' => 'int',
                'label' => 'Pressure Rating',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 158,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'pressure_rating',
            259
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'ultra_low_nox',
            [
                'type' => 'int',
                'label' => 'Ultra Low NOx',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 159,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'ultra_low_nox',
            260
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'indoor_outdoor',
            [
                'type' => 'int',
                'label' => 'Indoor/Outdoor',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 160,
                'searchable' => false,
                'comparable' => true,
                'filterable' => true
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'indoor_outdoor',
            261
        );
        $eavSetup->addAttribute(
            Product::ENTITY,
            'commercial_residential_dual',
            [
                'type' => 'int',
                'label' => 'Commercial/Residential/Dual',
                'input' => 'select',
                'default' => '',
                'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Table',
                'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                'visible' => true,
                'used_in_product_listing' => true,
                'user_defined' => true,
                'required' => false,
                'sort_order' => 161,
                'searchable' => false,
                'comparable' => true,
                'filterable' => false
            ]
        );
        $eavSetup->addAttributeToGroup(
            Product::ENTITY,
            'Default',
            $groupName,
            'commercial_residential_dual',
            262
        );
    }
    
        /**
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
}
