/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

const config = {
    map: {
        '*': {
            productOptionsQty: 'Infrangible_CatalogProductOptionQty/js/product-options-qty'
        }
    },
    config: {
        mixins: {
            'Infrangible_CatalogProductOption/js/price-options': {
                'Infrangible_CatalogProductOptionQty/js/price-options-mixin': true
            }
        }
    }
};
