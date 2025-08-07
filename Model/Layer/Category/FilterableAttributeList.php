/**
 * FilterableAttributeList.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
namespace DS\Attributes\Model\Layer\Category;
use Magento\Catalog\Model\Layer\Category\FilterableAttributeList as MagentoFilterableAttributeList;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Framework\App\Request\Http;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;
use Magento\Framework\Exception\NoSuchEntityException;

    /**
     * FilterableAttributeList class
     *
     * @extends MagentoFilterableAttributeList
     */
class FilterableAttributeList extends MagentoFilterableAttributeList
{
    const ENTITY_TYPE_CODE = 'catalog_product';
    protected $categoryFactory;
    protected $request;
    protected $attributeSetFactory;  
    
        /**
         * __construct method
         *
         * @param \Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory $collectionFactory
         * @param \Magento\Store\Model\StoreManagerInterface $storeManager
         * @param CategoryFactory $categoryFactory
         * @param Http $request
         * @param AttributeSetFactory $attributeSetFactory
         * @return void
         */
public function __construct(
        \Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory $collectionFactory,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        CategoryFactory $categoryFactory,
        Http $request,
        AttributeSetFactory $attributeSetFactory
    ) {
        $this->categoryFactory = $categoryFactory;
        $this->request = $request;
        $this->attributeSetFactory = $attributeSetFactory;
        parent::__construct($collectionFactory, $storeManager);
    }
    
        /**
         * getList method
         * @return void
         */
public function getList()
    {
        $currentCategory = $this->getCurrentCategory(); // Set variable value
        if(!$currentCategory){ // Check condition
            return [];
        }
        if($currentCategory && $currentCategory->getLevel() > 4){
            $currentCategoryUrlKey = $this->getCategoryUrlKey($currentCategory); // Set variable value
            if($currentCategoryUrlKey){ // Check condition
                $attributeSetId = $this->getAttributeSetIdByName($currentCategoryUrlKey); // Set variable value
            }
        }
        $collection = $this->collectionFactory->create(); // Set variable value
        if(isset($attributeSetId)){
            $collection->getSelect()
                ->join(
                    ['eea' => $collection->getTable('eav_entity_attribute')],
                    'main_table.attribute_id = eea.attribute_id',
                    []
                )
                ->where('eea.attribute_set_id IN (?)', $attributeSetId);
        }
        if($currentCategory && $currentCategory->getLevel() <= 4){
            $collection->getSelect()->where("main_table.attribute_code = 'brands' OR main_table.attribute_code = 'category_ids'");
        }
        $collection->setItemObjectClass(\Magento\Catalog\Model\ResourceModel\Eav\Attribute::class)
            ->addStoreLabel($this->storeManager->getStore()->getId())
            ->setOrder('frontend_label', 'ASC');
        $collection = $this->_prepareAttributeCollection($collection); // Set variable value
        $collection->load();
        return $collection;
    }
    
        /**
         * getCurrentCategory method
         * @return void
         */
private function getCurrentCategory()
    {
        $categoryId = $this->request->getParam('id'); // Set variable value
        if ($categoryId) { // Check condition
            $category = $this->categoryFactory->create()->load($categoryId); // Set variable value
            if ($category->getId()) {
                return $category;
            }
        }
        return null;
    }
    
        /**
         * getCategoryUrlKey method
         *
         * @param $category
         * @return void
         */
private function getCategoryUrlKey($category){
        return $category ? $category->getUrlKey(): null;
    }
    
        /**
         * getAttributeSetIdByName method
         *
         * @param $attributeSetName
         * @return void
         */
private function getAttributeSetIdByName($attributeSetName)
    {
        try {
             $attributeSet = $this->attributeSetFactory->create()->getCollection()
                ->addFieldToFilter('attribute_set_name', $attributeSetName)
                ->getFirstItem(); // Set variable value
            if ($attributeSet->getAttributeSetId()) {
                return $attributeSet->getAttributeSetId();
            }
        } catch (NoSuchEntityException $e) {
            return null;
        }
    }
}
