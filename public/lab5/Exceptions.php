<?php
// Файл: Exceptions.php

//виняток для нестачі коштів
class InsufficientFundsException extends Exception {}
//виняток для некоректної суми
class InvalidAmountException extends Exception {}