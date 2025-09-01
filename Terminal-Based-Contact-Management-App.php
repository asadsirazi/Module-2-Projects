<?php
//  Project 1: Terminal-Based Contact Management App

$contacts = [];

function addContact(array &$contacts, string $name, string $email, string $phone): void
{
    $contacts[] = ["name" => $name, "email" => $email, "phone" => $phone];
}

function displayContacts(array $contacts): void
{
    if (empty($contacts)) {
        echo "No contacts available.\n";
    } else {
        foreach ($contacts as $contact) {
            echo "Name: {$contact['name']} | Email: {$contact['email']} | Phone: {$contact['phone']}\n";
        }
    }
}

while (true) {
    echo "\n--- Contact Management System ---\n";
    echo "1. Add a Contact\n2. View Contacts\n3. Exit\n";

    $choice = (int) readline("Select an option: ");

    if ($choice === 1) {
        $name  = (string) readline("Enter contact name : ");
        $email = (string) readline("Enter email address : ");
        $phone = (string) readline("Enter phone number : ");

        addContact($contacts, $name, $email, $phone);

        echo "\nContact added successfully:\n";
        echo "  Name : $name\n";
        echo "  Email: $email\n";
        echo "  Phone: $phone\n";

    } elseif ($choice === 2) {
        echo "\nYour contact list:\n";
        displayContacts($contacts);

    } elseif ($choice === 3) {
        echo "Exiting... Goodbye!\n";
        break;

    } else {
        echo "Invalid choice. Please try again.\n";
    }
}
?>