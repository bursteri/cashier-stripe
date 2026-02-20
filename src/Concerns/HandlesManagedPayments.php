<?php

namespace Laravel\Cashier\Concerns;

use Laravel\Cashier\Cashier;

trait HandlesManagedPayments
{
    /**
     * Indicates if managed payments should be used for this instance.
     *
     * @var bool
     */
    public bool $managedPayments = false;

    /**
     * Enable Stripe Managed Payments for this instance.
     *
     * @return $this
     */
    public function managedPayments()
    {
        $this->managedPayments = true;

        return $this;
    }

    /**
     * Determine if managed payments is enabled.
     *
     * @return bool
     */
    protected function isManagedPaymentsEnabled(): bool
    {
        return $this->managedPayments || Cashier::$usesManagedPayments;
    }
}
