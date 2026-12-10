<?php
namespace Plinct\Cms\Http\View\Component\Navbar;

abstract class NavbarAbstract
{
	/**
	 * @var string|null
	 */
	protected ?string $title;
	/**
	 * @var array|null
	 */
	protected ?array $tabs = null;
	/**
	 * @var int
	 */
	protected int $level = 2;
	/**
	 * @var array|null
	 */
	protected ?array $search = null;
  /**
   * @var ?string
   */
  protected ?string $type = null;
  /**
   * @var array
   */
  protected array $wrapper;

	/**
	 * @param string|null $title
	 * @return NavbarAbstract
	 */
	public function setTitle(?string $title): static
	{
		$this->title = $title;
		return $this;
	}

	/**
	 * @param array|null $tabs
	 * @param array|null $attributes
	 * @return NavbarAbstract
	 */
	public function setTabs(?array $tabs, array $attributes = null): static
	{
		if (is_array($tabs)) {
			foreach ($tabs as $link => $value) {
				$attr = $attributes ? array_merge(['href' => $link], $attributes) : ['href'=>$link];
				$this->tabs[] = ['tag' => 'a', 'attributes' => $attr, 'content' => $value];
			}
		}
		return $this;
	}

	/**
	 * @param int $level
	 * @return NavbarAbstract
	 */
	public function setLevel(int $level = 2): static
	{
		$this->level = $level;
		return $this;
	}

	/**
	 * @param array|null $search
	 * @return NavbarAbstract
	 */
	public function setSearch(?array $search): static
	{
		$this->search = $search;
		return $this;
	}

  /**
   * @param string $type
   */
  protected function setType(string $type): void
  {
    $this->type = $type;
  }

  /**
   */
  protected function setWrapper(): void
  {
    $this->wrapper = ['tag'=>'nav', 'attributes'=>['class'=>'menu']];
  }


  /**
   * @param string $name
   * @param $value
   */
  protected function setAttributes(string $name, $value): void
  {
    $this->wrapper['attributes'][$name] = $value;
  }

	/**
	 * @param $content
	 * @return NavbarAbstract
	 */
  public function content($content): static
  {
    $this->wrapper['content'][] = $content;
    return $this;
  }
}
