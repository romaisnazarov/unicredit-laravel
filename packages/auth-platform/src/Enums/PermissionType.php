<?php

declare(strict_types=1);

namespace Tech\Auth\Platform\Enums;

enum PermissionType: string
{
    # Меню Страницы, Общий контент, Настройки, Словарь
    case CONTENT_LIST = 'platform.systems.content.list';
    case CONTENT_CREATE = 'platform.systems.content.create';
    case CONTENT_UPDATE = 'platform.systems.content.update';
    case CONTENT_DELETE = 'platform.systems.content.delete';
    case CONTENT_ACTIVE = 'platform.systems.content.active';

    # Меню Уведомления сайта
    case WARNING_LIST = 'platform.systems.warning.list';
    case WARNING_CREATE = 'platform.systems.warning.create';
    case WARNING_UPDATE = 'platform.systems.warning.update';
    case WARNING_DELETE = 'platform.systems.warning.delete';
    case WARNING_ACTIVE = 'platform.systems.warning.active';

    # Меню Валюты
    case CURRENCY_LIST = 'platform.systems.currency.list';
    case CURRENCY_ACTION = 'platform.systems.currency';

    # Меню Офисы и банкоматы
    case ATM_LIST = 'platform.systems.atm.list';
    case ATM_CREATE = 'platform.systems.atm.create';
    case ATM_UPDATE = 'platform.systems.atm.update';
    case ATM_DELETE = 'platform.systems.atm.delete';

    # Меню Мониторинг
    case MONITORING_LIST = 'platform.systems.monitoring.list';
    case MONITORING = 'platform.systems.monitoring';

    # Меню История изменений
    case HISTORY = 'platform.systems.history';
}
