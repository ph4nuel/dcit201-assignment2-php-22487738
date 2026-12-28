<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 4: Abstraction (Report Exporters)
 */
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
