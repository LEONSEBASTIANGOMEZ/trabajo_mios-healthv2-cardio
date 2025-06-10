<?php

namespace App\Enums;

class ScheduleStates
{
    /**
     * Estado de agenda sin programar
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var int
     */
    const NO_SCHEDULING_STATE = 11;

    /**
     * Estado de agenda programada
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var int
     */
    const SCHEDULED_STATE = 12;

    /**
     * Estado de agenda confirmada
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var int
     */
    const CONFIRMED_STATE = 13;

    /**
     * Estado de agenda cancelada
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @var int
     */
    const CANCEL_STATE = 14;

    /**
     * Estado de agenda cancelada por sincronización
     * @author Yulisa Jiménez Ramos
     *
     * @var int
     */
    const CANCEL_SYNC_STATE = 65;
}
