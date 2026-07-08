const formater = new Intl.NumberFormat()

/**
 * Permet de formatter un nombre
 * @param {number} number 
 */
export function FormattedNumber({number}) {
    return formater.format(number)
}

// FormattedNumber.propTypes = {}