<?php

mysqli_free_result($result);  // frees the query result memory after fetching our results.
mysqli_close($conn);          // closes the database connection.

?>