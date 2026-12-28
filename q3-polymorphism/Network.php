<?php
/*
 * Name: Akpabie Phanuel Adote Yannick
 * Student ID: 22487738
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
declare(strict_types=1);

// A backed enum: each case has a string value
enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
