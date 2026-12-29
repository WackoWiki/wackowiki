<?php

declare(strict_types=1);

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;
use PhpParser\PrettyPrinter\Standard;

/**
 * Collects the message keys of one file of the wiki.
 *
 * The visitor walks over the syntax tree and looks for the calls of the
 * method _t() of the engine and for the calls of the global function _t()
 * of the installer. A key that is built from literals, from a ternary of
 * literals and from a concatenation of literals has a known set of keys,
 * every other key is built at runtime and is reported as dynamic.
 */
final class MessageVisitor extends NodeVisitorAbstract
{
	/**
	 * The keys that the file asks for.
	 *
	 * @var array<string, bool>
	 */
	public array $used = [];

	/**
	 * The keys that the file builds at runtime.
	 *
	 * @var array<string, bool>
	 */
	public array $dynamic = [];

	/**
	 * The number of arguments of the perc_replace() call of a message.
	 *
	 * @var array<string, array<int, bool>>
	 */
	public array $arguments = [];

	/**
	 * The names of the functions and of the methods that look a message up.
	 *
	 * The method _t() of the engine and the global function _t() of the
	 * installer look a message up, the method _t_set() of the engine and the
	 * global function _t_set() of the installer look a message set up. Both
	 * of them read the message catalogue of the wiki.
	 */
	private const LOOKUPS = ['_t', '_t_set'];

	public function __construct(private Standard $printer) {}

	public function enterNode(Node $node)
	{
		if (!$node instanceof Node\Expr\StaticCall
			&& !$node instanceof Node\Expr\MethodCall
			&& !$node instanceof Node\Expr\FuncCall)
		{
			return null;
		}

		$name = self::callee_name($node);

		if ($name === 'perc_replace')
		{
			$this->collect_arguments($node);

			return null;
		}

		if (!in_array($name, self::LOOKUPS, true))
		{
			return null;
		}

		$args = $node->getArgs();

		if ($args === [])
		{
			return null;
		}

		$keys = self::resolve($args[0]->value);

		if ($keys === [])
		{
			$this->dynamic[$this->printer->prettyPrintExpr($args[0]->value)] = true;

			return null;
		}

		foreach ($keys as $key)
		{
			$this->used[$key] = true;
		}

		return null;
	}

	/**
	 * Collect the number of arguments of a perc_replace() call.
	 *
	 * Only the first argument of perc_replace() is the message itself, a
	 * message that is passed as a value is not filled.
	 */
	private function collect_arguments(Node\Expr\CallLike $node): void
	{
		$args = $node->getArgs();

		if ($args === [])
		{
			return;
		}

		$keys = self::resolve_message($args[0]->value);

		if ($keys === [])
		{
			return;
		}

		$count = count($args);

		foreach ($keys as $key)
		{
			$this->arguments[$key][$count] = true;
		}
	}

	/**
	 * The name of the called function or method.
	 *
	 * A function is called by its name, a method by its identifier. The
	 * name of a function is a Node\Name, the name of a method is a
	 * Node\Identifier.
	 */
	public static function callee_name(Node\Expr\CallLike $node): ?string
	{
		if ($node instanceof Node\Expr\FuncCall)
		{
			return $node->name instanceof Node\Name ? $node->name->toString() : null;
		}

		if ($node->name instanceof Node\Identifier)
		{
			return $node->name->toString();
		}

		return null;
	}

	/**
	 * The keys of an expression.
	 *
	 * @return array<int, string>
	 */
	public static function resolve(Node $expression): array
	{
		if ($expression instanceof Node\Scalar\String_)
		{
			return [$expression->value];
		}

		if ($expression instanceof Node\Expr\BinaryOp\Concat)
		{
			$left = self::resolve($expression->left);
			$right = self::resolve($expression->right);

			if ($left === [] || $right === [])
			{
				return [];
			}

			$keys = [];

			foreach ($left as $a)
			{
				foreach ($right as $b)
				{
					$keys[] = $a . $b;
				}
			}

			return array_values(array_unique($keys));
		}

		if ($expression instanceof Node\Expr\Ternary)
		{
			return array_values(array_unique(array_merge(
				self::resolve($expression->if),
				self::resolve($expression->else))));
		}

		return [];
	}

	/**
	 * The keys of an expression that holds a message.
	 *
	 * A message is the result of a call of _t(). A literal in such an
	 * expression is the fallback text of the code and not a key of the
	 * message set.
	 *
	 * @return array<int, string>
	 */
	public static function resolve_message(Node $expression): array
	{
		if ($expression instanceof Node\Expr\Ternary)
		{
			return array_values(array_unique(array_merge(
				self::resolve_message($expression->if),
				self::resolve_message($expression->else))));
		}

		if ($expression instanceof Node\Expr\StaticCall
			|| $expression instanceof Node\Expr\MethodCall
			|| $expression instanceof Node\Expr\FuncCall)
		{
			if (self::callee_name($expression) === '_t')
			{
				$args = $expression->getArgs();

				return $args === [] ? [] : self::resolve($args[0]->value);
			}
		}

		return [];
	}
}
