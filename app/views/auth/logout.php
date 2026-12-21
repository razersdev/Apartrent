<?php

Session::destroy();

header('Location: ' . BASE_URL . '/');
exit;