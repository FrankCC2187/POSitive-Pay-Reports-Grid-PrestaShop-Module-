<?php
/**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License version 3.0
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License version 3.0
 */

declare(strict_types=1);

namespace Module\DemoGrid\Grid\Definition\Factory;


use PrestaShop\PrestaShop\Core\Grid\Column\ColumnCollection;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\ActionColumn;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\DataColumn;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\OrderPriceColumn;
//use PrestaShop\PrestaShop\Core\Grid\Column\Type\Order\OrderPriceColumn;
use PrestaShop\PrestaShop\Adapter\Shop\Context;
use PrestaShop\PrestaShop\Core\Grid\Column\Type\Common\DateTimeColumn;
use PrestaShop\PrestaShop\Core\Grid\Definition\Factory\AbstractGridDefinitionFactory;
use PrestaShop\PrestaShop\Core\Grid\Filter\Filter;
use PrestaShop\PrestaShop\Core\Grid\Filter\FilterCollection;
use PrestaShopBundle\Form\Admin\Type\NumberMinMaxFilterType;
use PrestaShopBundle\Form\Admin\Type\DateRangeType;
use PrestaShopBundle\Form\Admin\Type\SearchAndResetType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

// require_once(dirname(__FILE__,7).'/modules/demo_grid/php/getDateFormat.php');

// $dateFormatFactory = new DateFormatFactory();

// $dateFormat = $dateFormatFactory->getDateFormating();


class ProductGridDefinitionFactory extends AbstractGridDefinitionFactory
{
    const GRID_ID = 'order';
    // public function __construct(
    //     Context $context
    // ) {
    //     parent::__construct($context, $translator);
    // }

    /**
     * {@inheritdoc}
     */
    protected function getId()
    {
        return self::GRID_ID;
    }

    /**
     * {@inheritdoc}
     */
    protected function getName()
    {
        return $this->trans('Orders', [], 'Modules.Demogrid.Admin');
    }

    /**
     * {@inheritdoc}
     */
    
   
    protected function getColumns()
    {
        
        $dateFormat = array_key_exists('stringdate', $_COOKIE) ? $_COOKIE['stringdate'] : 'mm/d';

        //$context = Context::getContext();
        // $dateformat = new DateFormatFactory();
        // $format= $dateformat->getDateFormating();
        //$dateFormat = $this->context->language->date_format_lite;
        return (new ColumnCollection())
            ->add(
                (new DataColumn('id_order'))
                    ->setOptions([
                        'field' => 'id_order',
                    ])
            )
            ->add(
                (new DataColumn('reference'))
                ->setName($this->trans('Reference', [], 'Modules.Demogrid.Admin'))
                    ->setOptions([
                        'field' => 'reference',
                        'sortable' => true
                    ])
            )
           ->add(
                (new DataColumn('total_paid'))
                ->setName($this->trans('Amount', [], 'Modules.Demogrid.Admin'))
                    ->setOptions([
                        'field' => 'total_paid',
                    ])
            )
            //  ->add(
            //      'total_paid',
            //      FormType\MoneyType::class,
            //      [
            //          'required' => false,
            //          'mapped' => false,
            //          'label' => $this->translator->trans('Price (tax incl.)', [], 'Admin.Catalog.Feature'),
            //          'currency' => 'USD',
            //      ]
            //  )
            ->add(
                (new DataColumn('invoice_date'))
                ->setName($this->trans('Date', [], 'Modules.Demogrid.Admin'))
                    ->setOptions([
                        'field' => 'invoice_date',
                    ])
            )
            ->add((new DateTimeColumn('invoice_date'))
                ->setName($this->trans('Date', [], 'Admin.Global'))
                ->setOptions([
                    'field' => 'invoice_date',
                    'format' => $dateFormat,
                ])
            )
            ->add(
                (new DataColumn('name'))
                    ->setName($this->trans('Status', [], 'Modules.Demogrid.Admin'))
                    ->setOptions([
                        'field' => 'name',
                    ])
            )
            ->add(
                (new ActionColumn('actions'))
                    ->setName($this->trans('Actions', [], 'Admin.Actions'))
            );
            ;
    }

    /**
     * {@inheritdoc}
     */
    protected function getFilters()
    {
        return (new FilterCollection())
            ->add(
                (new Filter('id_order', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('ID', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('id_order')
            )
            ->add(
                (new Filter('reference', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('Reference', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('reference')
            )
            ->add(
                (new Filter('total_paid', NumberMinMaxFilterType::class, [
                    'min_field_options' => [
                        'attr' => [
                            'placeholder' => $this->trans('Min', [], 'Admin.Global'),
                        ],
                    ],
                    'max_field_options' => [
                        'attr' => [
                            'placeholder' => $this->trans('Max', [], 'Admin.Global'),
                        ],
                    ],
                ]))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('Amount', [], 'Admin.Global'),
                            'currency' => 'USD',
                        ],
                        
                    ])
                    ->setAssociatedColumn('total_paid')
            )
            ->add((new Filter('invoice_date', DateRangeType::class))
                ->setTypeOptions([
                    'required' => false,
                ])
                ->setAssociatedColumn('invoice_date')
            )
            ->add(
                (new Filter('name', TextType::class))
                    ->setTypeOptions([
                        'required' => false,
                        'attr' => [
                            'placeholder' => $this->trans('Status', [], 'Admin.Global'),
                        ],
                    ])
                    ->setAssociatedColumn('name')
            )
         
            ->add(
                (new Filter('actions', SearchAndResetType::class))
                    ->setTypeOptions([
                        'reset_route' => 'admin_common_reset_search_by_filter_id',
                        'reset_route_params' => [
                            'filterId' => self::GRID_ID,
                        ],
                        'redirect_route' => 'demo_grid_index',
                    ])
                    ->setAssociatedColumn('actions')
            )
            
                       
        ;
    }
}
