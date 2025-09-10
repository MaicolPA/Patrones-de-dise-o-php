<?php
interface OutputStrategy {
    public function show(string $message): void;
}

class ConsoleOutput implements OutputStrategy {
    public function show(string $message): void {
        echo "Consola: " . $message . PHP_EOL;
    }
}

class JsonOutput implements OutputStrategy {
    public function show(string $message): void {
        echo json_encode(["mensaje" => $message], JSON_PRETTY_PRINT) . PHP_EOL;
    }
}

class TxtOutput implements OutputStrategy {
    private string $file;

    public function __construct(string $file = "output.txt") {
        $this->file = $file;
    }

    public function show(string $message): void {
        file_put_contents($this->file, $message . PHP_EOL, FILE_APPEND);
        echo "Mensaje guardado en archivo: {$this->file}" . PHP_EOL;
    }
}

class MessageContext {
    private OutputStrategy $strategy;

    public function __construct(OutputStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(OutputStrategy $strategy): void {
        $this->strategy = $strategy;
    }

    public function showMessage(string $message): void {
        $this->strategy->show($message);
    }
}

$message = "Hola, este es un mensaje con Strategy Pattern";

$context = new MessageContext(new ConsoleOutput());
$context->showMessage($message);

$context->setStrategy(new JsonOutput());
$context->showMessage($message);

$context->setStrategy(new TxtOutput());
$context->showMessage($message);