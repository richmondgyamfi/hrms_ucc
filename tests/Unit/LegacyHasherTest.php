<?php

namespace Tests\Unit;

use App\Auth\LegacyHasher;
use PHPUnit\Framework\TestCase;

class LegacyHasherTest extends TestCase
{
    private LegacyHasher $hasher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->hasher = new LegacyHasher;
    }

    public function test_it_verifies_a_bcrypt_password(): void
    {
        $stored = password_hash('correct horse', PASSWORD_BCRYPT);

        $this->assertTrue($this->hasher->check('correct horse', $stored));
        $this->assertFalse($this->hasher->check('wrong', $stored));
    }

    public function test_it_verifies_an_unsalted_md5_password(): void
    {
        $stored = md5('legacypass');

        $this->assertTrue($this->hasher->check('legacypass', $stored));
        $this->assertFalse($this->hasher->check('nope', $stored));
    }

    public function test_it_verifies_an_uppercase_md5_password(): void
    {
        // Some legacy rows store the digest upper-cased.
        $stored = strtoupper(md5('legacypass'));

        $this->assertTrue($this->hasher->check('legacypass', $stored));
    }

    public function test_it_verifies_a_plaintext_password(): void
    {
        $this->assertTrue($this->hasher->check('DNw4r85G', 'DNw4r85G'));
        $this->assertFalse($this->hasher->check('DNw4r85G', 'different'));
    }

    public function test_an_8_char_plaintext_is_not_mistaken_for_a_hash(): void
    {
        // Guards the classifier: a short alphanumeric string is plaintext, not md5.
        $this->assertTrue($this->hasher->check('aQh6TFCN', 'aQh6TFCN'));
    }

    public function test_a_null_or_empty_stored_password_never_matches(): void
    {
        $this->assertFalse($this->hasher->check('anything', null));
        $this->assertFalse($this->hasher->check('anything', ''));
        $this->assertFalse($this->hasher->check('', ''));
    }

    public function test_make_always_produces_bcrypt(): void
    {
        $made = $this->hasher->make('newpassword');

        $this->assertStringStartsWith('$2y$', $made);
        $this->assertTrue($this->hasher->check('newpassword', $made));
    }

    public function test_needs_rehash_is_true_for_plaintext_and_md5_but_not_bcrypt(): void
    {
        $this->assertTrue($this->hasher->needsRehash('DNw4r85G'));
        $this->assertTrue($this->hasher->needsRehash(md5('x')));
        $this->assertFalse($this->hasher->needsRehash(password_hash('x', PASSWORD_BCRYPT)));
    }

    public function test_is_bcrypt_distinguishes_the_safe_state(): void
    {
        $this->assertTrue($this->hasher->isBcrypt('$2y$12$abcdefghijklmnopqrstuv'));
        $this->assertFalse($this->hasher->isBcrypt('DNw4r85G'));
        $this->assertFalse($this->hasher->isBcrypt(md5('x')));
        $this->assertFalse($this->hasher->isBcrypt(null));
    }
}
