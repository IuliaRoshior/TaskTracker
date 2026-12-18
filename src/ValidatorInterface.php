<?php
/**
 * Интерфейс валидатора данных.
 */
interface ValidatorInterface
{
    public function validate(array $data): array;
}