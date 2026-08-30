<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning callback</title>
</head>
<body>
    <script>
        const numbers = [0,1,2,3,4,5,6,7,8,9];
        let filteredArray = [];

        function filterArray (array, callback) {

            const newArray = []; // Сама переменная newArray не изменяется, поэтому можно написать const, а не let. Меняются только элемены массива.

            for (let i = 0; i < array.length; i++) {
                if (callback(array[i])) {
                    newArray.push(array[i]);
                }
            }

            return newArray;
        }

        filteredArray = filterArray(numbers, function(item) {
            // Проверка на четное число через остаток от деления на 2
            return item % 2 == 0 // это сокращенная запись (item % 2 == 0) ? true : false. Условие item % 2 == 0 уже является логическим.
        });

        console.log(filteredArray);

    </script>
</body>
</html>