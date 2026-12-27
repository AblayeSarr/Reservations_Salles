<?php

namespace App\Exception;

/** Jeton CSRF absent ou périmé : la session a pu être perdue entre-temps. */
class FormulaireExpireException extends AccesRefuseException
{
}
