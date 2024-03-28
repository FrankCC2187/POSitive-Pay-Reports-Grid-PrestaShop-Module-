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

namespace Module\ReportGrid\Grid\Query;

use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Query\QueryBuilder;
use PrestaShop\PrestaShop\Adapter\Configuration;
use PrestaShop\PrestaShop\Core\Grid\Query\AbstractDoctrineQueryBuilder;
use PrestaShop\PrestaShop\Core\Grid\Query\DoctrineSearchCriteriaApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Query\Filter\DoctrineFilterApplicatorInterface;
use PrestaShop\PrestaShop\Core\Grid\Query\Filter\SqlFilters;
use PrestaShop\PrestaShop\Core\Grid\Search\SearchCriteriaInterface;

/**
 * Defines all required sql statements to render products list.
 */
class ProductQueryBuilder extends AbstractDoctrineQueryBuilder
{
    /**
     * @var DoctrineSearchCriteriaApplicatorInterface
     */
    private $searchCriteriaApplicator;

    /**
     * @var int
     */
    private $contextLanguageId;

    /**
     * @var int
     */
    private $contextShopId;

    /**
     * @var bool
     */
    private $isStockSharingBetweenShopGroupEnabled;

    /**
     * @var int
     */
    private $contextShopGroupId;

    /**
     * @var string
     */
    private $currencySign;

    /**
     * @var string
     */
    private $currencyIsoCode;

    /**
     * @var string
     */
    private $dateFormatFull;

    /**
     * @var DoctrineFilterApplicatorInterface
     */
    private $filterApplicator;

    /**
     * @var Configuration
     */
    private $configuration;

    public function __construct(
        Connection $connection,
        string $dbPrefix,
        DoctrineSearchCriteriaApplicatorInterface $searchCriteriaApplicator,
        int $contextLanguageId,
        int $contextShopId,
        int $contextShopGroupId,
        bool $isStockSharingBetweenShopGroupEnabled,
        string $currencySign,
        string $currencyIsoCode,
        string $dateFormatFull,
        DoctrineFilterApplicatorInterface $filterApplicator,
        Configuration $configuration
    ) {
        parent::__construct($connection, $dbPrefix);
        $this->searchCriteriaApplicator = $searchCriteriaApplicator;
        $this->contextLanguageId = $contextLanguageId;
        $this->contextShopId = $contextShopId;
        $this->isStockSharingBetweenShopGroupEnabled = $isStockSharingBetweenShopGroupEnabled;
        $this->contextShopGroupId = $contextShopGroupId;
        $this->filterApplicator = $filterApplicator;
        $this->configuration = $configuration;
        $this->currencySign = $currencySign;
        $this->$currencyIsoCode = $currencyIsoCode;
        $this->dateFormatFull = $dateFormatFull;
    }

    /**
     * {@inheritdoc}
     */
    public function getSearchQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder
    {
        /**select reference AS OrderNumber, id_order as OrderId, total_paid as Amount, invoice_date as Date, current_state as Status 
            from  we7f_orders 
            where module = 'positivepayment'*/
            
        $qb = $this->getQueryBuilder($searchCriteria->getFilters());
        
        $qb->setParameter('id_curr', $this->currencySign);
        $qb->setParameter('id_iso', $this->currencyIsoCode);
        $qb->setParameter('date_form', '%'.str_replace('/','/%',str_replace('H','%H',str_replace(':',':%',$this->dateFormatFull))));

        $qb
            ->select('o.`id_order`, o.`reference`, CONCAT(:id_curr, FORMAT(o.`total_paid`, 2, :id_iso )) as total_paid, DATE_FORMAT(o.`date_add`, :date_form) as invoice_date, o.`current_state`')
            ->addSelect('ps.`name`');

        $this->searchCriteriaApplicator
            ->applyPagination($searchCriteria, $qb)
            ->applySorting($searchCriteria, $qb);

        return $qb;
    }

    /**
     * {@inheritdoc}
     */
    public function getCountQueryBuilder(SearchCriteriaInterface $searchCriteria): QueryBuilder
    {
        $qb = $this->getQueryBuilder($searchCriteria->getFilters());
        $qb->select('COUNT(o.`id_order`)');

        return $qb;
    }

    /**
     * Gets query builder.
     *
     * @param array $filterValues
     *
     * @return QueryBuilder
     */
    private function getQueryBuilder(array $filterValues): QueryBuilder
    {
        $qb = $this->connection
            ->createQueryBuilder()
            ->from($this->dbPrefix . 'orders', 'o' )
            ->innerJoin(
                'o',
                $this->dbPrefix . 'order_state_lang',
                'ps',
                'ps.`id_order_state` = o.`current_state`'
            )
            /**->left(
                'o',
                $this->dbPrefix . 'order_state_lang',
                'ps',
                'ps.`id_order_state` = o.`current_state`'
            )*/
            
        //    ->andWhere('o.`module`=positivepayment')
        ;
        
        $sqlFilters = new SqlFilters();
        $sqlFilters
            ->addFilter(
                'id_order',
                'o.`id_order`',
                SqlFilters::WHERE_STRICT
            );
        $this->filterApplicator->apply($qb, $sqlFilters, $filterValues);

        $qb->setParameter('id_shop', $this->contextShopId);
        $qb->setParameter('id_lang', $this->contextLanguageId);

        foreach ($filterValues as $filterName => $filter) {
            if ('reference' === $filterName) {
                $qb->andWhere('o.`reference` LIKE :reference');
                $qb->setParameter('reference', '%' . $filter . '%');

                continue;
            }
            if ('name' === $filterName) {
                $qb->andWhere('ps.`name` LIKE :name');
                $qb->setParameter('name', '%' . $filter . '%');

                continue;
            }
            if ('total_paid' === $filterName) {
                if (isset($filter['min_field'])) {
                    $qb->andWhere('o.`total_paid` >= :price_min');
                    $qb->setParameter('price_min', $filter['min_field']);
                }
                if (isset($filter['max_field'])) {
                    $qb->andWhere('o.`total_paid` <= :price_max');
                    $qb->setParameter('price_max', $filter['max_field']);
                }
            }
            if ('invoice_date' === $filterName) {
                $qb->andWhere('o.invoice_date >= :invoice_date AND o.invoice_date <= :date_to');
                $qb->setParameter('invoice_date', sprintf('%s 0:0:0', $filter['from']));
                $qb->setParameter('date_to', sprintf('%s 23:59:59', $filter['to']));

                if (isset($filter['from'])) {
                    $qb->andWhere('o.invoice_date >= :invoice_date');
                    $qb->setParameter('invoice_date', sprintf('%s 0:0:0', $filter['from']));
                }

                if (isset($filter['to'])) {
                    $qb->andWhere('o.invoice_date <= :date_to');
                    $qb->setParameter('date_to', sprintf('%s 23:59:59', $filter['to']));
                }

                continue;
            }
        }

        return $qb;
    }
}
