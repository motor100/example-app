<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning callback</title>
</head>
<body>
    <script>
        const numbers = [1, 2, 3, 6, 7, 9];

        function createMultiplierCheck(factor) {
            return function (number) {

                const newArray = [];

                for (const item of factor) {
                    if (item % number == 0) {
                        newArray.push(item);
                    }
                    
                }

                return newArray;
            }
        }

        let closure = createMultiplierCheck(numbers);

        let isDivisibleByThree = closure(3);

        console.log(isDivisibleByThree);

        let isEven = closure(2);

        console.log(isEven);

    </script>
</body>
</html>