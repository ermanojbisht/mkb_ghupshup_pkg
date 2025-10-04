<?php

namespace Mkb\Ghupshup\Messages;

class GupshupMessage
{
    public string $content = '';
    public array $variables = [];
    public ?string $recipient = null;

    /**
     * Set the message content (for raw messages).
     */
    public function content(string $content): self
    {
        $this->content = $content;
        return $this;
    }

    /**
     * Set the template and variables.
     */
    public function template(string $template, array $variables = []): self
    {
        $this->content = $template;
        $this->variables = $variables;
        return $this;
    }

    /**
     * Set the recipient's phone number.
     */
    public function to(string $recipient): self
    {
        $this->recipient = $recipient;
        return $this;
    }

    /**
     * Check if the message is using a template.
     */
    public function isTemplate(): bool
    {
        return !empty($this->variables);
    }
}
