<?php
class Animal 
{
	public function __construct(
		protected string $name,
		private int $age
	) {}

	public function speak(): string 
	{

		//public — anywhere
		//protected — class + children
		//private — class only

		//Key keywords public function speak(): string 
		//{
			return "{$this->name} says...";
		//}
	}
}

class Dog extends Animal 
{
	public function speak(): string 
	{
		return "{$this->name} says woof!";
	}
}
?>